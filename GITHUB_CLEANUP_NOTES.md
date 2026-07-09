# GitHub Cleanup Notes

This package was prepared from a Hostinger `public_html` export for GitHub/portfolio use.

## Security cleanup

The original archive contained a real CodeIgniter database configuration file. It was **not included** in this package:

- `application/config/database.php`

A safe placeholder file was added instead:

- `application/config/database.example.php`

Because the original database credential file existed in the hosting export, the database password should be considered exposed to anyone with access to that backup. For best security, rotate/change the database password in Hostinger and update the production configuration.

## Removed folders/files

- `uploads/` user-generated/runtime media
- cache/temp/log folders
- backup/archive/database dump files
- `.DS_Store` and OS metadata files
- font binary assets
- generated source-map files

## Notes

This repository is a cleaned source snapshot for portfolio/version-control purposes. It is not a full production backup because runtime uploads and secrets were intentionally excluded.
