pipeline {
    agent any

    stages {
        stage('build') {
            steps {
                echo 'build stage is running'
                // Example build step:
                sh 'echo "Building PHP web module..."'
            }
        }

        stage('deploy') {
            steps {
                echo 'deploy stage is running'
                // Example deploy step:
                sh 'echo "Deploying containerized app..."'
            }
        }
    }
}
