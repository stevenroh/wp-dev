# Make sure the theme is activated
wp-env run cli wp theme activate theme_name
wp-env run cli wp media import /var/www/html/content/images/logo.svg

# Permalinks structure and flush rewrite rules
wp-env run cli wp rewrite structure /%postname%/
wp-env run cli wp rewrite flush

# Import the WordPress content
wp-env run cli wp import /var/www/html/content/wp-export/site_name.WordPress.xml --authors=skip

# Set homepage and blog page
wp-env run cli wp option update show_on_front page
wp-env run cli wp option update page_on_front $(wp-env run cli wp post list --post_type=page --name=Homepage --field=ID)

# Set category base
wp-env run cli wp option update category_base categorie