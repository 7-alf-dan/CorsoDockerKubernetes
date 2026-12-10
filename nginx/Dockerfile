FROM debian:13.0-slim

RUN apt-get update && apt-get install nginx -y && apt-get clean

COPY nginx/default.conf /etc/nginx/conf.d/default.conf

COPY src/ /var/www/html/

RUN rm -rf /etc/nginx/sites-enabled/default && rm -rf /var/www/html/index.nginx-debian.html && rm -rf /usr/share/nginx/html/index.html

EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]