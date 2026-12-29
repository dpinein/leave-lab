# Leave Requests practice lab (dummy data only)

1. Create a GitHub repository `leave-lab` and upload these files, keeping the folders (if the hidden `.devcontainer` folder does not upload, use Add file > Create new file, name it `.devcontainer/devcontainer.json` and paste the contents).
2. Code > Codespaces > Create codespace on main (2-core).
3. In the terminal: `docker compose -f ci/compose.yaml up -d --build`
4. Open the Jenkins port (8080). Password: `docker compose -f ci/compose.yaml exec jenkins cat /var/jenkins_home/secrets/initialAdminPassword`
5. Install suggested plugins and create your user.
6. New Item > Pipeline > "Pipeline script from SCM" > Git > your repository URL, branch `*/main`, script path `Jenkinsfile`.
7. Build Now. Check port 8081, approve, then check port 8082.

A private repository needs an access token added in Jenkins credentials. A public one is simplest, as it holds dummy code only.
Stop the codespace after each session to save free hours.
Never put DJAG code, data or passwords in this lab.
