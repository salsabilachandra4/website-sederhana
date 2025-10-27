pipeline {
    agent any

    environment {
        IMAGE_NAME = 'salsabilachandra/laravel-simple'
        CONTAINER_NAME = 'laravel-simple-app'
        REGISTRY_CREDENTIALS = 'dockerhub-credentials'  // ID credentials di Jenkins
        PORT = '8084'
    }

    stages {
        stage('Checkout') {
            steps {
                echo '📦 Checkout source code...'
                checkout scm
            }
        }

        stage('Build Laravel Dependencies') {
            steps {
                echo '⚙️ Install Composer dependencies...'
                bat 'composer install --no-dev --optimize-autoloader'
            }
        }

        stage('Build Docker Image') {
            steps {
                echo '🐳 Building Docker image...'
                bat """
                docker build -t ${IMAGE_NAME}:${BUILD_NUMBER} .
                """
            }
        }

        stage('Push Docker Image') {
            steps {
                echo '📤 Pushing Docker image to Docker Hub...'
                withCredentials([usernamePassword(credentialsId: REGISTRY_CREDENTIALS, usernameVariable: 'USER', passwordVariable: 'PASS')]) {
                    bat """
                    docker login -u %USER% -p %PASS%
                    docker push ${IMAGE_NAME}:${BUILD_NUMBER}
                    docker tag ${IMAGE_NAME}:${BUILD_NUMBER} ${IMAGE_NAME}:latest
                    docker push ${IMAGE_NAME}:latest
                    """
                }
            }
        }

        stage('Deploy Container') {
            steps {
                echo '🚀 Deploying Laravel container...'
                bat """
                docker stop ${CONTAINER_NAME} || echo "Container not running"
                docker rm ${CONTAINER_NAME} || echo "No container to remove"
                docker run -d -p ${PORT}:80 --name ${CONTAINER_NAME} ${IMAGE_NAME}:latest
                """
            }
        }
    }

    post {
        success {
            echo "✅ Build & Deploy berhasil! Akses di: http://localhost:${PORT}"
        }
        failure {
            echo "❌ Build gagal. Cek log error di Jenkins console."
        }
    }
}
