# Malton London Website

GitHub-ready source snapshot for the **Malton London** website.

**Website:** https://maltonlondon.co.uk

## Project overview

This repository contains a cleaned PHP / CodeIgniter-based website structure prepared for portfolio and version-control use. The project represents the digital presence for Malton London, a UK-based academic training and consultancy brand.

## Included

- Application source structure
- Public assets and front-end resources required for the website layout
- CodeIgniter application/system structure
- Sanitized database configuration example
- GitHub-ready `.gitignore`
- Cleanup notes documenting removed files

## Removed before publishing

For security and repository hygiene, the following were removed before preparing this package:

- Real database configuration file: `application/config/database.php`
- Runtime uploads and user-generated files: `uploads/`
- Cache, temporary and log folders
- Backup/archive/database dump files
- Local OS files such as `.DS_Store`
- Font binary assets and generated source maps

## Local setup note

To run the project locally or on a server, create a real database config file from:

```text
application/config/database.example.php
```

Rename/copy it to:

```text
application/config/database.php
```

Then fill in the correct database credentials for the target environment.

## Repository purpose

This repository is intended as a professional portfolio/code snapshot, not a full production backup. Production-only uploads, credentials and server-specific files are intentionally excluded.
