echo "Do migrations"

if [ -z "${RUNNER_ECS_SUBNET}" ] || \
   [ -z "${RUNNER_ECS_SG}" ] || \
   [ -z "${RUNNER_ECS_TD_MIGRATIONS}" ] || \
   [ -z "${RUNNER_ECS_CLUSTER}" ] || \
   [ -z "${RUNNER_LOG_GROUP_API}" ]
  then
    echo "Cant get service parameters"
    exit 1
fi

echo "Check the image ${CI_COMMIT_SHORT_SHA}"
aws ecr describe-images \
    --repository-name ${RUNNER_ECR_API_NAME} \
    --image-id="[{\"imageTag\":\"${CI_COMMIT_SHORT_SHA}\"}]" \
    --output="text" || exit 1

echo "Update the task definition"
ecs update "${RUNNER_ECS_TD_MIGRATIONS}" \
    --tag "${CI_COMMIT_SHORT_SHA}" \
    --diff \
    --deregister || exit 2

echo "Run the task"
TASK_ID=`ecs run "${RUNNER_ECS_CLUSTER}" "${RUNNER_ECS_TD_MIGRATIONS}" 1 \
    --subnet "${RUNNER_ECS_SUBNET}" \
    --securitygroup "${RUNNER_ECS_SG}" \
    --launchtype FARGATE | grep "arn:aws:ecs:" | cut -f 3 -d "/"`

echo "Wait for the task ${TASK_ID} finish..."
aws ecs wait tasks-stopped \
    --cluster "${RUNNER_ECS_CLUSTER}" \
    --tasks "${TASK_ID}" || exit 3

echo "Migrations log:"
echo "----------------------------------------------------------------"
aws logs get-log-events \
    --log-group-name "${RUNNER_LOG_GROUP_API}" \
    --log-stream-name "ecs/${RUNNER_LOG_STREAM_API}-migrations/${TASK_ID}" --query="events" --output="text" | tee ./migrations.log
echo "----------------------------------------------------------------"

cat ./migrations.log | grep MIGRATIONS_IS_GOOD || exit 4

echo "Done"
