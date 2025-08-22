#!/bin/bash

# This script patches the hardcoded URLs in the PHP SDK from localhost to api.appatonce.com
# Used when publishing to the public repository

echo "🔧 Patching URLs for public repository..."

# Patch the Constants.php file
if [ -f "src/Constants.php" ]; then
    echo "  Patching src/Constants.php..."
    sed -i.bak "s|http://localhost:8091/api/v1|https://api.appatonce.com/api/v1|g" src/Constants.php
    sed -i.bak "s|ws://localhost:8091|wss://api.appatonce.com|g" src/Constants.php
    rm src/Constants.php.bak
fi

# Also patch any example files that might have localhost URLs
for file in examples/*.php examples/*/*.php; do
    if [ -f "$file" ]; then
        if grep -q "localhost:809" "$file"; then
            echo "  Patching $file..."
            sed -i.bak "s|http://localhost:8091|https://api.appatonce.com|g" "$file"
            sed -i.bak "s|ws://localhost:8091|wss://api.appatonce.com|g" "$file"
            rm "$file.bak"
        fi
    fi
done

echo "✅ URL patching complete!"