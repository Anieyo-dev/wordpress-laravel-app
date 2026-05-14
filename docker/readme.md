# Creaconfigurator wordpress documentation

If you have wordpress created, backup your site, then add to config : docker-compose.yml

```
volumes:
  db:
  creaconfigurator-wordpress-data:
    driver: local
    driver_opts:
      type: none
      o: bind
      device: ${PWD}/../../creaconfigurator-wordpress // here add your dir path.
```

## To use theme
Remember to change server settings at php.ini. 
Custom file uploads.ini in config directory. 
