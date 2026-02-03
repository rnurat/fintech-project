FROM node:22-bullseye

WORKDIR /app

ARG DOCKER_HOST_USER
ARG DOCKER_HOST_UID
ARG DOCKER_HOST_GROUP
ARG DOCKER_HOST_GID

RUN set -xe && delgroup dialout || true

RUN groupadd --gid "$DOCKER_HOST_GID" "$DOCKER_HOST_GROUP" \
    && useradd --uid "$DOCKER_HOST_UID" \
       --gid "$DOCKER_HOST_GID" \
       --create-home \
       --shell /bin/bash \
       "$DOCKER_HOST_USER"

RUN chown -R "$DOCKER_HOST_UID:$DOCKER_HOST_GID" /app

USER $DOCKER_HOST_USER

COPY --chown=$DOCKER_HOST_USER:$DOCKER_HOST_GROUP package*.json ./

COPY --chown=$DOCKER_HOST_USER:$DOCKER_HOST_GROUP . .

EXPOSE 5173
