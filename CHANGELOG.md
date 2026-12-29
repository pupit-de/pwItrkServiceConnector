Changelog
=========

0.4.1 (2026-12-29)
------------------
- Fix: after updating from 0.3 on a site with LanguageSupport, the kept previous version is still offered

0.4.0 (2026-12-29)
------------------
- Replaces the bundled `LegalTextInterface.php` 1.0.6 from 2020 with the official SDK 1.4.0 of IT-Recht Kanzlei (folder `sdk/`)
- Security: the HTML of a legal text is checked against the allowlist of the official specification
- Security: requests without a valid token no longer get the PHP version of the server
- Security: a new token can be created under Setup > Rechtstexte
- Fix: on multi-language sites, a text could be stored in the wrong language. The language is now part of the settings, and texts that cannot be assigned are rejected
- Fix: the previous version is kept and restored per language
- Fix: two legal texts can no longer be assigned to the same field
- Fix: the request is finished by ProcessWire instead of `exit()`, so that code running after a page save is completed
- New: the portal receives the address of the updated page, accepts the XML as request body as well, and gets the documented error codes

0.3.1 (2026-12-29)
------------------
- Shows the main domain from SeoMaestro as website address, if that module is installed

0.3.0 (2026-12-29)
------------------
- Keeps the previous version of a text and can bring it back
- Rejects texts containing scripts or forms
- The token is no longer displayed, but can be copied

0.2.0 (2026-12-29)
------------------
- Token from `random_bytes()`, comparison with `hash_equals()`
- No IP addresses in the log
- Works without LanguageSupport
- Checks page and field before saving

0.1.0 (2022-06-16)
------------------
- Test transfers of the portal (language and country "XX") are never stored
