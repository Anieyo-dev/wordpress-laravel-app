FROM wordpress:6.9.4-php8.3-apache
LABEL maintainer="Oliwer <oliwer.budnik@gmail.com>"

RUN apt-get update \
	&& apt-get install -y libmcrypt-dev

RUN a2enmod ssl
RUN a2enmod headers