#!/bin/bash
# Fix all storeAs calls in HomepageSectionController.php

FILE="app/Http/Controllers/Admin/HomepageSectionController.php"

echo "Fixing storeAs calls..."

# Replace each pattern with direct file write
sed -i "s|\$path = \$itemFile->storeAs('homepage/items', \$iFilename, 'public');\$items\[\$iIdx\]\['image_url'\] = '/storage/' \. \$path;|\\\$url = \$this->saveUploadedImage(\\\$itemFile, 'homepage/items', \$warnings); if (\\\$url) \$items[\\\$iIdx]['image_url'] = \\\$url;|g" "$FILE"

sed -i "s|\$path = \$stepFile->storeAs('homepage/steps', \$sFilename, 'public');\$steps\[\$sIdx\]\['image_url'\] = '/storage/' \. \$path;|\\\$url = \$this->saveUploadedImage(\\\$stepFile, 'homepage/steps', \$warnings); if (\\\$url) \$steps[\\\$sIdx]['image_url'] = \\\$url;|g" "$FILE"

sed -i "s|\$path = \$avatarFile->storeAs('homepage/testimonials', \$aFilename, 'public');\$testimonials\[\$tIdx\]\['avatar_url'\] = '/storage/' \. \$path;|\\\$url = \$this->saveUploadedImage(\\\$avatarFile, 'homepage/testimonials', \$warnings); if (\\\$url) \$testimonials[\\\$tIdx]['avatar_url'] = \\\$url;|g" "$FILE"

sed -i "s|\$path = \$appFile->storeAs('homepage/apps', \$aFilename, 'public');\$items\[\$iIdx\]\['image_url'\] = '/storage/' \. \$path;|\\\$url = \$this->saveUploadedImage(\\\$appFile, 'homepage/apps', \$warnings); if (\\\$url) \$items[\\\$iIdx]['image_url'] = \\\$url;|g" "$FILE"

echo "Done! Checking remaining storeAs calls:"
grep -c "storeAs" "$FILE" || echo "0 storeAs calls remaining"
grep -c "saveUploadedImage" "$FILE"
