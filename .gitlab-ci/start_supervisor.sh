echo "Create new TASK_DEFINITION for supervisor service"
TASK_DEFINITION=$(aws ecs describe-task-definition --task-definition "${TD_SERVICE_SUPERVISOR}" --region "us-east-1")
NEW_TASK_DEFINITION=$(echo $TASK_DEFINITION | jq --arg IMAGE "${RUNNER_ECR_API_TAG}:${CI_COMMIT_SHORT_SHA}" '.taskDefinition | .containerDefinitions[0].image = $IMAGE | del(.taskDefinitionArn) | del(.revision) | del(.status) | del(.requiresAttributes) | del(.compatibilities) |  del(.registeredAt)  | del(.registeredBy)')
NEW_TASK_INFO=$(aws ecs register-task-definition --region "us-east-1" --cli-input-json "$NEW_TASK_DEFINITION")
NEW_REVISION=$(echo $NEW_TASK_INFO | jq '.taskDefinition.revision')

echo "Update SUPERVISOR service TASK DEFINITION"
aws ecs update-service --cluster ${RUNNER_ECS_CLUSTER} --service ${RUNNER_ECS_SERVICE_SUPERVISOR} --task-definition ${TD_SERVICE_SUPERVISOR}:${NEW_REVISION}

echo "Deploy SUPERVISOR"
STARTSERVICE=$(aws ecs update-service --cluster ${RUNNER_ECS_CLUSTER} --service ${RUNNER_ECS_SERVICE_SUPERVISOR} --desired-count 1)

echo "Done"
