FROM nginx:alpine3.21-slim

COPY ./conf.d /etc/nginx/conf.d

RUN apk update && apk upgrade --no-cache && apk add --no-cache nginx

EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]
