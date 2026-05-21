#! /bin/bash

# Get .env.deployment
if [ -f .env.deployment ]
then
  set -a; source .env.deployment; set +a
fi

# Check $TARGET_SERVER if not exist then exit
if [ -z "$TARGET_SERVER" ] ; then echo "\$1 not provided" && exit -1 ; fi

IFS=':' read -r -a TARGET_SERVER_ARR <<< "$TARGET_SERVER"

# Loop over
for SERVER in "${TARGET_SERVER_ARR[@]}"
do
    echo "Updating on: $SERVER ..."

    ssh -tt -oStrictHostKeyChecking=no $SERVER "\
        docker image prune -a -f"
    echo "Successfully Pruning: $SERVER"

    ssh -tt -oStrictHostKeyChecking=no $SERVER "\
      docker --config ~/.$CI_PROJECT_ID login -u $CI_DEPLOY_USER -p $CI_DEPLOY_PASSWORD $CI_REGISTRY \
      && docker --config ~/.$CI_PROJECT_ID pull -q $IMAGE_NAME \
      && docker container stop $CONTAINER_NAME || true \
      && docker container rm $CONTAINER_NAME || true \
      && echo \"Starting new container: with image $IMAGE_NAME ...\" \
      && sed -i 's#<image>#$IMAGE_NAME#g' docker-compose.yml   \
      && sed -i 's#<container>#$CONTAINER_NAME#g' docker-compose.yml  \
      && docker compose up -d --force-recreate \
      && sed -i 's#$IMAGE_NAME#<image>#g' docker-compose.yml   \
      && sed -i 's#$CONTAINER_NAME#<container>#g' docker-compose.yml  "
    echo "Successfully Updating: $SERVER"
done
