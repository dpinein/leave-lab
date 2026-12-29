pipeline {
  agent any
  options { disableConcurrentBuilds() }
  triggers { pollSCM('H/2 * * * *') }
  parameters {
    string(name: 'ROLLBACK_TAG', defaultValue: '', description: 'Earlier build number to redeploy to production')
  }
  environment { TAG = "${params.ROLLBACK_TAG ?: env.BUILD_NUMBER}" }
  stages {
    stage('Build') {
      when { expression { !params.ROLLBACK_TAG } }
      steps { sh 'docker compose build' }
    }
    stage('Test') {
      when { expression { !params.ROLLBACK_TAG } }
      steps {
        sh 'docker run --rm leave-app:$TAG sh -c "php -l /var/www/html/index.php && php -l /var/www/html/lib.php && php /srv/tests/test.php"'
      }
    }
    stage('Deploy to TEST') {
      when { expression { !params.ROLLBACK_TAG } }
      steps { sh 'APP_PORT=8081 docker compose -p leave-test up -d --no-build --wait' }
    }
    stage('Approve') {
      steps { input message: "Release build ${env.TAG} to PRODUCTION?" }
    }
    stage('Deploy to PRODUCTION') {
      steps { sh 'APP_PORT=8082 docker compose -p leave-prod up -d --no-build --wait' }
    }
  }
}
