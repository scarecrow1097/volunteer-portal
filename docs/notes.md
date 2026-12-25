# Technical notes

## Docker setup and verification

The Docker image built successfully using PHP 8.3. The container
generated an application key and ran all nine database migrations.

I opened the homepage and submitted the demonstration registration
form. The form displayed the submitted fields; it did not save a
registration to the database.

I stopped and restarted the same container and confirmed that the
homepage worked again. Restarting did not require rebuilding the image.

No Docker build failure was recorded during these checks. After a
break, I needed to review the difference between an image and a
container: the image packages the application, and the container is
an instance created from it.

## Git and GitHub lesson

I initially ran git log before creating my first commit. Git reported
that the main branch did not have any commits yet. I had staged the
files, but staging alone did not create a saved checkpoint.

I learned that git add selects changes, git commit saves a checkpoint
on my computer, and git push uploads commits to GitHub. A local commit
does not update GitHub until I push it.

After creating the first commit, git log displayed it. I then pushed
it successfully to GitHub. I later repeated this workflow to record
the verified Docker checks in the README.

## Evidence preparation

Nine screenshots are organized in docs/screenshots/assignment2
and have been committed and pushed to GitHub. They document the
Docker build, running container, application checks, startup logs,
Git workflow, and initial tool setup.

The final assignment PDF is still being prepared.
## VPS Deployment

The project was successfully deployed on iximiuz Labs using Docker.

To make the website accessible externally, I exposed port 8000 through the playground.

The free plan limits deployment time to one hour.
