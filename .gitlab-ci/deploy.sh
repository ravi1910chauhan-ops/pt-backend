echo "Deploy services"

echo "Check the image ${CI_COMMIT_SHORT_SHA}"
aws ecr describe-images \
    --repository-name ${RUNNER_ECR_API_NAME} \
    --image-id="[{\"imageTag\":\"${CI_COMMIT_SHORT_SHA}\"}]" \
    --output="text" || exit 1

echo "Deploy API"
ecs deploy ${RUNNER_ECS_CLUSTER} ${RUNNER_ECS_SERVICE_API} \
    --tag ${CI_COMMIT_SHORT_SHA} \
    --diff \
    --timeout 900 \
    --deregister || exit 3
