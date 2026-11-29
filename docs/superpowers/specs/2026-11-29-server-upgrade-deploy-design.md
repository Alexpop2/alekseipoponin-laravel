# Server upgrade & deploy — 46.254.21.84

Date: 2026-11-29 · Status: draft for approval

## Intent

The new alekseipoponin.com (Laravel 13, merged into `dev`) needs PHP ≥ 8.3; the server runs Ubuntu 22.04
with PHP 8.1 (end of life). Aleksei wants the server itself brought up to date, then the new site live.
Email on this server must keep working afterwards. Downtime of site, email and VPN during the work is
accepted.

## Current state (recon 2026-11-29, read-only)

- Ubuntu 22.04.5, kernel 5.15, 1 GB RAM, 30 GB disk (12 GB free), up 4 weeks. Hostname
  `mail.alekseipoponin.com` (myhostname in postfix: `p524629.kvmvps`).
- User `alex` (groups www-data, mail, sudo); sudo needs a password.
- Running: nginx 1.18, php8.0-fpm, php8.1-fpm, mysql, redis, docker/containerd, postfix, dovecot,
  opendkim, named (no zones configured, not authoritative), openvpn-server@server, ipsec + xl2tpd (L2TP
  VPN), vsftpd, fail2ban, unattended-upgrades, qemu-guest-agent, snapd.
- Extra apt sources: `ondrej/php` (for focal: stale), nodesource, github-cli, ubuntu-esm-infra.
- nginx sites:
  - `alekseipoponin.com` → php8.1-fpm (FastCGI), root `/home/alex/alekseipoponin-laravel/public`,
    certbot cert `alekseipoponin.com-0001`. **Keep.**
  - `alekseipoponin.ru` → proxy to :3000 (old Nuxt site). Drop.
  - `azizsystem.alekseipoponin.ru` → php, `~/azizsystem`. Drop.
  - `coopnotes.app` → php, `~/coopnotes`. Drop.
  - `gitc.alekseipoponin.com` → php, `~/gangs-in-the-city`. Drop.
  - `kalmykservice.kalmykia.su` → proxy to :5001 / :8020, certs in `/root/ssl-certs/`. Drop
    (confirmed by Aleksei).
  - Not served but present: `~/easypayment`, `~/imemo-laravel-test`. Drop.
- Current site deploy: git clone of `github.com/Alexpop2/alekseipoponin-laravel` in
  `~/alekseipoponin-laravel`, `.env` with `APP_ENV=production`, mail via SMTP
  `mail.alekseipoponin.com:587` user `alekseipoponin` (password in `.env`, carried over).
- Postfix TLS cert: `/etc/letsencrypt/live/mail.alekseipoponin.com`. Mail for `post@alekseipoponin.com`
  delivers to local user `post` (alekseipoponin.com is in `mydestination`).

## Goals

- Ubuntu 26.04 LTS via 22.04 → 24.04 → 26.04 `do-release-upgrade`.
- New site live at https://alekseipoponin.com on the distro PHP (8.3+; whatever 26.04 ships), nginx +
  php-fpm, HTTPS via existing certbot certs, gzip on.
- Email works after: send (contact form → post@alekseipoponin.com; DKIM-signed) and receive (IMAP via
  dovecot), TLS valid.
- VPN (OpenVPN and L2TP/IPsec) back up after the upgrade.
- Old apps removed, with backups kept off-server.

## Non-goals

- Moving to a new server, changing DNS, changing mail architecture.
- Fixing or modernising the VPN beyond getting it running again.
- Containerising the site.

## Anti-goals

- Losing mailboxes or DKIM keys.
- Deleting anything not on the confirmed drop list.
- Leaving the temporary passwordless sudo rule in place.
- Starting the upgrade without a provider snapshot.

## Approaches considered

- **A. OS upgrade first, then deploy on distro PHP. Chosen by Aleksei.** One clean end state, no
  third-party PHP source; site down for part of the window.
- B. Deploy now on PHP 8.4 from the ondrej PPA, upgrade OS later. Rejected: release upgrades disable
  PPAs, so PHP would have to be redone; two disruptive windows.
- (Fresh server was offered earlier and declined: Aleksei prefers updating this server.)

## Design

### 0. Prerequisites (Aleksei)
1. Provider snapshot taken and confirmed.
2. Temporary rule `/etc/sudoers.d/90-claude-temp`: `alex ALL=(ALL) NOPASSWD:ALL` (Aleksei runs one
   command via `! ssh -t ...`). Removed in the final step.
3. OK to push `dev` to GitHub.
4. Drop list confirmed: azizsystem, coopnotes, gitc, kalmykservice (+ easypayment, imemo-laravel-test
   dirs). alekseipoponin.ru: awaiting answer.

### 1. Backup (before touching anything)
- Into `/root/backup-2026-11-29/`, then copied to the Mac (scratchpad → a folder Aleksei names, default
  `~/Backups/server-2026-11-29/`): `/etc` (tar), all MySQL databases (`mysqldump --all-databases`),
  `/home/alex` minus `vendor`/`node_modules`, `/home/*/Maildir` and `/var/mail`, opendkim keys,
  `/etc/letsencrypt`, `/root/ssl-certs`, crontabs, `docker ps -a` + `docker images` listing,
  `dpkg --get-selections`.

### 2. Clean-up (shrinks what the upgrade has to carry)
- Disable + remove nginx sites on the drop list; delete their app directories; drop their MySQL
  databases (already backed up); stop/remove their docker containers/images (and the pm2/node process on
  :3000 if any).
- Remove php8.0 packages; remove the `ondrej/php` source and stale `*.distUpgrade`/`*.save` lists.
- If nothing else uses them after the drop: remove docker, redis, vsftpd. (MySQL kept only if a kept
  thing uses it — the new site does not; decision recorded in the plan run after inspection.)
- `apt full-upgrade` on 22.04 and reboot so the starting point is fully patched.

### 3. Release upgrades
- `do-release-upgrade` 22.04 → 24.04, reboot, verify (ssh, nginx, postfix, dovecot, opendkim, VPN),
  then 24.04 → 26.04, reboot, verify again.
- Run inside `screen`/`tmux` (ssh drop must not kill the upgrade); keep config files where a prompt asks
  for maintainer vs. local version for postfix/dovecot/opendkim/nginx/openvpn/ipsec/fail2ban (keep local).
- Re-enable nodesource for Node 24 LTS (needed for `npm run build`; Vite 8 needs Node ≥ 20.19).

### 4. PHP + site
- Install distro `php-fpm php-cli php-mbstring php-xml php-curl php-zip php-intl php-bcmath` (no DB
  extension needed), composer (keep `/usr/local/bin/composer`, self-update).
- nginx vhost: point `fastcgi_pass` at the new fpm socket, add `gzip` for text assets, long cache headers
  for `/build/` and `/assets/`. Keep certbot SSL lines.
- Deploy in place in `~/alekseipoponin-laravel`: `git fetch && git checkout dev && git pull`,
  `composer install --no-dev -o`, `npm ci && npm run build`, `php artisan optimize`.
- `.env` migration: keep `APP_KEY`, `APP_URL`, mail settings; rename/replace `CACHE_DRIVER` →
  `CACHE_STORE=file`, `SESSION_DRIVER=file`, `QUEUE_CONNECTION=sync`, remove DB settings (or leave
  unused), `MAIL_FROM_ADDRESS=noreply@alekseipoponin.com`, `MAIL_FROM_NAME="No Reply"`, `APP_NAME="Aleksei
  Poponin"`.
- Permissions: `storage/` and `bootstrap/cache` writable by www-data.
- A small `deploy.sh` in the repo for future deploys (same steps).

### 5. Verify
- `https://alekseipoponin.com` 200, correct page, assets load, HTTP→HTTPS redirect, www works.
- Contact form end-to-end: message arrives in `post`'s mailbox, DKIM `pass` in headers.
- External mail: send from the server to an outside address Aleksei provides, and from outside to
  post@; check both arrive.
- `certbot renew --dry-run` passes.
- VPN services active; Aleksei confirms a client can connect.
- fail2ban, unattended-upgrades active.

### 6. Finish
- Remove `/etc/sudoers.d/90-claude-temp`.
- Report: what was removed, where backups are, anything that needs Aleksei.

## Constraints

- 1 GB RAM: release upgrade and `npm run build` are fine but slow; add a 2 GB swapfile if none exists.
- 12 GB free: clean-up before upgrading.
- Everything runs over ssh as `alex` with sudo.
- If a release upgrade fails mid-way and can't be repaired quickly, restore the snapshot and stop.

## Builder's calls (Aleksei may override)

- **Unlisted things** (docker containers, crontabs, :3000 process, MySQL DBs, other users' homes and
  mailboxes, FTP accounts): with sudo, inventory everything first; anything not clearly belonging to a
  dropped app goes to Aleksei in **one** list before clean-up starts. Nothing unexplained is deleted.
- **Mail baseline before the upgrade:** send a test mail to an outside address and from outside to post@
  *before* any change, and record the result (incl. DKIM/SPF headers). Verification after the upgrade
  means "at least as good as before". Fixing pre-existing deliverability problems is out of scope; report
  them.
- **Reboot safety:** before each reboot, check netplan config and that sshd is enabled; keep a second
  ssh session open during upgrades; run upgrades in `tmux`.

## Left to the builder

- Exact command sequences, ordering inside each phase, how checks are scripted.
- Whether MySQL/redis/docker are removed after inspecting what (if anything) still uses them —
  recorded as rulings.

## Outcome (2026-11-30)

- Ubuntu 26.04.1 LTS (kernel 7.0), PHP 8.5, Node 22 (Ubuntu package), Composer 2.11. Site deployed with
  `deploy.sh`; HTTPS for alekseipoponin.com **and www** (certificate expanded), gzip + asset caching.
- Removed after backup (`~/Backups/server-2026-11-29` on the Mac, `/root/backup-2026-11-29` on the server):
  sites alekseipoponin.ru, azizsystem, coopnotes, gitc, kalmykservice; apps easypayment,
  imemo-laravel-test; MySQL, Redis, Docker, vsftpd, PHP 8.0/8.1, pm2, stale apt sources; unused certificates.
- Dovecot 2.3 → 2.4: config rewritten (`/etc/dovecot/local.conf`; old config in
  `/root/dovecot-2.3-config-2026-11-30`). `mail_inbox_path = .` keeps INBOX in the Maildir root.
- opendkim: socket moved back to `inet:8891@localhost` (26.04 ignores `/etc/default/opendkim`).
- OpenVPN 2.7: added `data-ciphers … :AES-256-CBC` so old profiles still connect.
- **L2TP/IPsec disabled**: Ubuntu's libreswan 5.2 has no IKEv1, which L2TP needs. Old build + configs in
  `/root/libreswan-local-backup-2026-11-30.tgz`. OpenVPN remains.
- Mail baseline (before = after): SPF pass, reverse DNS (iprev) fail, DKIM on locally-submitted mail none;
  contact-form mail is DKIM-signed.
- Temporary sudo rule removed.
