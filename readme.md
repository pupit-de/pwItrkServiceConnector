ITRK-Service for ProcessWire
============================
Module for the automated transfer of imprint, data protection declaration and terms and conditions from IT-Recht Kanzlei to your ProcessWire installation

What is ITRK Service for ProcessWire?
-------------------------------------
ITRK-Service for ProcessWire is a free module for ProcessWire CMS. It provides an interface to the update service of IT-Recht Kanzlei, via which the legal texts of your online presence are automatically updated. In this way, the texts remain legally secure and warning-proof in the long term. Imprint, data protection declaration, revocation and general terms and conditions are currently supported.

Requirements
------------
ProcessWire 3.0.145 or newer, PHP 7.4 or newer with the extensions libxml and SimpleXML. The admin screens are in German.

Installation
------------
1. Copy the files to `site/modules/ItrkService/`, refresh the modules and install "IT-Recht Kanzlei: Rechtstexte".
2. Open Setup > Rechtstexte. For each legal text choose the page and the textarea field that the text is written to. **The transferred text replaces the whole content of that field.** On multi-language sites, also enter the language of the text (e.g. `de`).
3. In the client portal of IT-Recht Kanzlei, set up the interface "ProcessWire" with the website address and the API token shown on that screen, then transfer the texts.

The endpoint is `/itrkapi`. Transfers and rejected requests are logged in Setup > Logs > itrkapi, without tokens or IP addresses.

Good to know
------------
- Before a text is replaced, the previous version is kept. Setup > Rechtstexte offers a button to bring it back.
- Requests are validated by the official SDK of IT-Recht Kanzlei. Texts containing scripts, forms or other markup that is not part of the specification are rejected.
- Only superusers can open Setup > Rechtstexte.
- Some texts contain an image that is loaded from `www.it-recht-kanzlei.de`. The module stores the text unchanged. If your website must not load anything from other servers, handle this image in your template file.

Updating from 0.1.0
-------------------
Replace all files, delete `ItrkService.js` and `LegalTextInterface.php`, then refresh the modules. Settings and token are kept. Please create a new token once under Setup > Rechtstexte and enter it in the client portal, because 0.1.0 derived the token from the time of installation.

License
-------
The module is licensed under CC BY-SA 4.0, see `LICENSE`. The folder `sdk/` contains the unmodified [IT-Recht Kanzlei plugin SDK](https://github.com/it-recht-kanzlei/itrk-plugin-sdk) 1.4.0 under the MIT license, see `sdk/LICENSE`.
