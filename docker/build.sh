#!/usr/bin/env bash

set -e

# Build script for PHP CLI Docker images
# Usage: ./docker/build.sh [php_version]
# Example: ./docker/build.sh 8.3

PHP_VERSIONS=("8.2" "8.3" "8.4")
IMAGE_NAME="trhq-phpstan-rules"

# If a version is provided as argument, build only that version
if [ -n "$1" ]; then
    PHP_VERSIONS=("$1")
fi

echo "Building Docker images for PHP versions: ${PHP_VERSIONS[*]}"

for PHP_VERSION in "${PHP_VERSIONS[@]}"; do
    echo ""
    echo "Building image for PHP ${PHP_VERSION}..."
    docker build \
        --build-arg PHP_VERSION="${PHP_VERSION}" \
        -f docker/Dockerfile.cli \
        -t "${IMAGE_NAME}:php${PHP_VERSION}" \
        -t "${IMAGE_NAME}:latest" \
        .

    echo "✓ Built ${IMAGE_NAME}:php${PHP_VERSION}"
done

echo ""
echo "All images built successfully!"
echo ""
echo "Available images:"
docker images | grep "${IMAGE_NAME}"
