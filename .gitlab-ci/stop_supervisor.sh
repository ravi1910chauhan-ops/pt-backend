echo "Stop SUPERVISOR"
STOPSERVICE=$(aws ecs update-service --cluster ${RUNNER_ECS_CLUSTER} --service ${RUNNER_ECS_SERVICE_SUPERVISOR} --desired-count 0)
