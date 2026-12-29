# Deployment guide

## Requirements

- PHP
- Linux webserver (Apache/nginx)
- [pandas](https://pandas.pydata.org/docs/getting_started/index.html)
- [numpy](https://numpy.org/install/)
- [scipy](https://scipy.org/install/)
- [statsmodels](https://www.statsmodels.org/stable/index.html)

## Setup

HyPE as a web application can be deployed simply by cloning the repository in a valid directory visible to a linux web-server:

```bash
# as root
cd /var/www/html
git clone https://github.com/vflorelo/hype_web
cd hype_web
tar -zxf css.tar.gz
tar -zxf js.tar.gz
```

However, special attention should be paid to:
- Setting the right permissions for the hype folder, it should be writable by the user running the web-server (for Ubuntu: www-data):
```bash
# as root
chown -R www-data:www-data /var/www/html/hype_web
chmod 775 /var/www/html/hype_web
```

- Adjusting the php.ini values so that the webserver can take big files:
```ini
max_execution_time  = 30
max_input_time      = 60
post_max_size       = 1024M
upload_max_filesize = 1024M
```
- Allow `shell_exec()` in your PHP installation

Once the files have been deployed, you can test your installation by using the [example.full.idlist](example/example.full.idlist), [example.set.idlist](example/example.set.idlist) and [example.ipr.tsv](example/example.ipr.tsv), either used as an existing job_id (see [readme](README.md)) or as files to be uploaded to the HyPE web interface.