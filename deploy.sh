#!/bin/bash

# Laravel Request Logging Application Deployment Script

set -e

echo "🚀 Starting Laravel Request Logging Application Deployment..."

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo "❌ Docker is not installed. Please install Docker first."
    exit 1
fi

# Check if Docker Compose is installed
if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose is not installed. Please install Docker Compose first."
    exit 1
fi

# Stop any existing containers
echo "🛑 Stopping existing containers..."
docker-compose down --remove-orphans

# Build the Docker image
echo "🔨 Building Docker image..."
docker-compose build --no-cache

# Start the application
echo "🚀 Starting the application..."
docker-compose up -d

# Wait for the application to be ready
echo "⏳ Waiting for the application to be ready..."
sleep 30

# Check if the application is running
if curl -f http://localhost:8080 > /dev/null 2>&1; then
    echo "✅ Application is running successfully!"
    echo "🌐 Access the application at: http://localhost:8080"
    echo "📊 View logs API at: http://localhost:8080/api/logs"
    echo "📈 View statistics at: http://localhost:8080/api/logs/stats"
    echo ""
    echo "🧪 Test endpoints:"
    echo "  - GET http://localhost:8080/test"
    echo "  - POST http://localhost:8080/test"
    echo "  - GET http://localhost:8080/slow"
    echo "  - GET http://localhost:8080/error"
else
    echo "❌ Application failed to start. Check the logs:"
    docker-compose logs
    exit 1
fi

echo ""
echo "📋 Useful commands:"
echo "  - View logs: docker-compose logs -f"
echo "  - Stop application: docker-compose down"
echo "  - Restart application: docker-compose restart"
echo "  - Clean up old logs: docker-compose exec laravel-app php artisan logs:cleanup" 