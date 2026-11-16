# Technical notes - working draft

## Compatibility issue identified during preparation

Although composer.json permits PHP 8.1, the supplied composer.lock contains
packages that require PHP 8.2 or newer (for example, symfony/string v7.4.21).
The Dockerfile therefore selects PHP 8.3, matching the original setup guide,
and restores locked packages with composer install.

This is a static finding, not a claim that a Docker build has passed.
After running the project, record the biggest problem actually encountered,
the exact error, the fix, and the verification result here.

## Git/GitHub lesson to verify through practice

A commit records a local snapshot; a push sends commits to the remote repository.
Use git status before staging, inspect the staged diff, and make meaningful commits
as each stage is completed. Do not commit .env, vendor, or local SQLite data.
After completing the workflow, replace this paragraph with your own main lesson.

## Evidence still required

- Successful Docker build output.
- Running container in docker ps.
- Browser demonstration of the portal and registration submission.
- GitHub commit history and repository URL.
- Screenshots saved in docs/screenshots/ and included in the final PDF.
