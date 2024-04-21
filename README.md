# CMS FOR ANY DYNAMIC SITE

# Techstack

- Codeigniter-v3 : https://www.codeigniter.com/userguide3/
- Bootstrap v3.3.7 : https://getbootstrap.com/docs/3.3/components
- Font Awesome 4.7.0 : https://fontawesome.com/v4/icons/
- icons : https://www.w3schools.com/icons/bootstrap_icons_glyphicons.asp 

## Project Setup

1. Download the sdk project
2. Extract the downloaded .zip file and Copy all its files and folders inside the project folder where you want to integrate this sd.
3. Create database and import the db/database.sql file.
4. Run all the migrations from db/migrations.sql
5. Set database details and baseurl in app/config/development/constants.php
6. Done, now you can open this project in your localhost


## Integrations Steps
- replace all src="img/gislogo.png"  with src="<?php echo siteAsset('img/gislogo.png') ?>"
- replace all link href="disclosure.php"  with href="<?php echo base_url('disclosure') ?>"