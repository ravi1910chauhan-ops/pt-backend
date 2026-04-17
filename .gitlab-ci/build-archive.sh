echo "Build and upload the project image"

echo "Login to ECR"
aws ecr get-login --no-include-email | bash || exit 2

echo "Create .env file"
echo "${RUNNER_ENV_BACKEND_ARCHIVE_BASE64}" | base64 --decode > ./.env
test -s ./.env || exit 3

echo "Create Oauth keys"
mkdir -p /var/www/html/storage
echo "${RUNNER_ENV_KEYS_BASE64}" | jq -r .OAUTH_PUBLIC_KEY | base64 --decode > /var/www/html/storage/oauth-public.key
echo "${RUNNER_ENV_KEYS_BASE64}" | jq -r .OAUTH_PRIVATE_KEY | base64 --decode > /var/www/html/storage/oauth-private.key
test -s /var/www/html/storage/oauth-public.key || exit 3
test -s /var/www/html/storage/oauth-private.key || exit 3

echo "Create version.txt"
echo "${CI_COMMIT_SHORT_SHA} ${CI_COMMIT_TAG}" > ./version.txt

echo "Build the image"
docker build -t ${RUNNER_ECR_API_ARCHIVE_TAG}:${CI_COMMIT_SHORT_SHA} --build-arg BUILDFROM=${RUNNER_ECR_SRC_TAG}:backend-8.0 -f ./.gitlab-ci/Dockerfile . || exit 4

echo "Push the image to ECR"
docker push ${RUNNER_ECR_API_ARCHIVE_TAG}:${CI_COMMIT_SHORT_SHA} || exit 5

echo "Clear"
docker rmi  ${RUNNER_ECR_API_ARCHIVE_TAG}:${CI_COMMIT_SHORT_SHA}

echo "Done"
