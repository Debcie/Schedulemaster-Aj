#!/bin/bash
# Quick setup script for Aj's Todo List on XAMPP
# Usage: bash setup.sh

echo "🚀 Aj's Todo List - XAMPP Setup Script"
echo "========================================"
echo ""

# Detect OS
if [[ "$OSTYPE" == "darwin"* ]]; then
    XAMPP_PATH="/Applications/XAMPP"
    echo "✓ Detected macOS"
elif [[ "$OSTYPE" == "linux-gnu"* ]]; then
    XAMPP_PATH="/opt/lampp"
    echo "✓ Detected Linux"
elif [[ "$OSTYPE" == "msys" || "$OSTYPE" == "cygwin" ]]; then
    XAMPP_PATH="C:/xampp"
    echo "✓ Detected Windows"
else
    echo "⚠ Unknown OS. Please set XAMPP_PATH manually."
    exit 1
fi

echo ""
echo "📁 XAMPP Path: $XAMPP_PATH"
HTDOCS_PATH="$XAMPP_PATH/htdocs/ajtodolist"

# Create directory
echo "📂 Creating XAMPP htdocs directory..."
mkdir -p "$HTDOCS_PATH"
echo "✓ Directory created: $HTDOCS_PATH"

# Copy files
echo ""
echo "📋 Copying project files..."
cp index.php "$HTDOCS_PATH/" 2>/dev/null && echo "✓ Copied index.php"
cp api.php "$HTDOCS_PATH/" 2>/dev/null && echo "✓ Copied api.php"
cp config.php "$HTDOCS_PATH/" 2>/dev/null && echo "✓ Copied config.php"
cp database.sql "$HTDOCS_PATH/" 2>/dev/null && echo "✓ Copied database.sql"

# Import database
echo ""
echo "🗄️  Setting up database..."

if command -v mysql &> /dev/null; then
    mysql -u root < "$HTDOCS_PATH/database.sql" 2>/dev/null
    echo "✓ Database imported"
else
    echo "⚠ MySQL not in PATH. Please manually import database.sql via phpMyAdmin"
    echo "   URL: http://localhost/phpmyadmin"
fi

echo ""
echo "✅ Setup complete!"
echo ""
echo "📍 Next steps:"
echo "   1. Start XAMPP (Apache & MySQL)"
echo "   2. Open: http://localhost/ajtodolist/"
echo ""
echo "🎯 Tips:"
echo "   - Press 'N' to quickly add a task"
echo "   - Press 'Escape' to close modals"
echo "   - Click moon icon 🌙 for dark mode"
echo ""
