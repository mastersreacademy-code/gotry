# GoTry design preview

Branch `design/gotry-v2-preview` contains the new Home, Activity Details and Parent portal presentation. Existing provider/admin forms inherit the warm palette and compact shared header. Review this branch separately before merging any design into dev.

## First installation on Crucial

Create `gotry-preview.missho.com.au` in cPanel Domains. Disable sharing the main domain document root. Set its document root to the absolute path printed by `echo "$HOME/repositories/gotry-preview/public"`. Enable AutoSSL for this host.

Create a new MySQL database and user in cPanel, grant that user all privileges on the new database, and record the prefixed names. Use only synthetic test data in this database.

Run through SSH

```bash
cd ~/repositories
git clone --branch design/gotry-v2-preview --single-branch git@github.com:mastersreacademy-code/gotry.git gotry-preview
cd ~/repositories/gotry-preview
cp .env.preview.example .env
nano .env
```

Fill `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` with the new database credentials. For payment testing, add the PayPal sandbox app credentials. Keep the other preview defaults. The mail log replaces outgoing email and the session cookie is restricted to this preview host.

```bash
cd ~/repositories/gotry-preview
bash deploy-preview.sh
php artisan db:seed --class=PayPalSandboxDemoSeeder --force
php artisan gotry:seed-demo-activities gotry-paypal-provider@example.test
```

The seeder prints synthetic role credentials. Keep those privately. It prepares a payable trial for parent payment testing. The second command creates soccer, piano and art activities awaiting approval. Sign in with the seeded admin account and approve them to populate Home. Then sign in as the seeded parent to add children and register. Do not import live accounts or copy the existing site's `.env`.

For subsequent updates

```bash
cd ~/repositories/gotry-preview
bash deploy-preview.sh
```

The script checks the exact branch, preview host, mail log, host-only cookie and a database name different from the sibling `gotry` checkout before migrations. Laravel view compilation runs during deployment. The original `deploy.sh` remains the dev deployment script.

## Review checklist

- Confirm HTTPS and `/health`, then check the page source contains `noindex,nofollow`.
- Home at desktop and mobile widths, search/category filtering, pagination and activity links.
- Activity detail with soccer, swimming, music and arts photos. Uploaded provider artwork takes precedence.
- Parent signup, add two children, choose child and session, accept agreement, register interest, then verify the correct child in My List.
- Parent tabs, child filtering, withdrawal, waitlist exit and restoration.
- Provider submission and admin approval with the seeded role accounts.
- Sandbox payment approval, capture and paid confirmation. No real payment credentials.

Local Node tests cover existing client logic. PHP rendering and database integration require PHP 8.3 and Composer and must be verified on the preview before this PR leaves Draft.

To take the preview offline, disable its subdomain in cPanel. Keep the checkout/database until review is complete so feedback remains reproducible.
