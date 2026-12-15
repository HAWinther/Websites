# Course feedback and questions

`feedback.php` accepts private questions, feedback and corrections. Name and reply
email are optional. The menu and footer include the current page in the form.
Slack and direct email remain available.

## Hosting

Requires PHP 7.3+ with sessions and a writable private data directory. By default
this is `cmb_feedback_data/` next to the site's folder, outside the subdomain's
public document root, following the AST1010 storage layout. Deploy that directory
outside every public document root. The PHP process must be able to create it,
or create it privately with owner-only permissions before enabling the form.
An Apache deny file is added as defence in depth; nginx deployments must also
keep this directory outside the document root. Submitted data is ignored by Git.

Optional server environment settings:

- `CMB_FEEDBACK_DATA_DIR`: absolute private data directory, outside the site.
- `CMB_FEEDBACK_EMAIL`: notification recipient; defaults to
  `h.a.winther@astro.uio.no`. An empty string disables notifications.
- `CMB_FEEDBACK_FROM`: sender authorized by the hosting mail service; defaults to
  `noreply@wintherscoming.no`, as used on AST1010.

Every accepted message is appended under a lock to `messages.jsonl` with an ID,
UTC timestamp, type, name, email, page/topic and message. Read/download this file
privately through SSH/SFTP; never publish it or commit it. PHP `mail()` then sends
a plain-text notification. The sender is fixed; a validated address can become
Reply-To. Mail failures are logged with the message ID and do not lose the saved
message. Confirmation says recorded, rather than claiming inbox delivery.

Verify notification delivery on the deployed host with a deliberate submission;
local tests capture mail instead of sending real email. If the host requires SMTP,
configure its PHP mail transport or an authorized sendmail wrapper. No SMTP password
is embedded in the website. Review retained messages and remove them when no longer
needed; there is no public inbox or automatic publication.

The form validates input on the server, escapes redisplayed values, requires a
session CSRF token, rotates the token after acceptance, and uses POST/redirect/GET
to prevent refresh duplication. It includes a hidden spam field, a one-minute
session cooldown and an atomic 20-message/hour per-address limit. Rate keys use a
private random HMAC secret; raw network addresses are not written into messages.
Error responses preserve the typed fields. The form works without JavaScript.

## Local validation

```bash
PHP_BIN=/path/to/php python3 tests/test_feedback.py
```

The test starts a temporary localhost PHP server, captures notifications to a
private temporary file using a fake sendmail command, and never sends real email.
It covers required fields, Unicode, CSRF/replay, header injection, escaping,
spam fields, size and type validation, both rate limits, redirect/refresh safety,
mail failure with a saved message, and honest storage errors. Temporary data and
the server are removed on exit. PHP syntax and desktop/mobile browser flow are
also checked during implementation.
