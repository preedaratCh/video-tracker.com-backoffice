<?php
// Simple deployment script - DELETE after use for security
// Access via: yoursite.com/deploy.php?secret=your_secret_key

$secret = 'your_secret_deployment_key_here'; // Change this!

if (!isset($_GET['secret']) || $_GET['secret'] !== $secret) {
    http_response_code(403);
    die('Access denied');
}

// Change to Laravel root directory
chdir(__DIR__ . '/../');

echo "<pre>";
echo "🚀 Starting deployment...\n\n";

// Clear caches
echo "📦 Clearing caches...\n";
exec('php artisan config:clear', $output1);
exec('php artisan cache:clear', $output2);
exec('php artisan view:clear', $output3);

// Optimize for production
echo "⚡ Optimizing for production...\n";
exec('php artisan config:cache', $output4);
exec('php artisan route:cache', $output5);
exec('php artisan view:cache', $output6);

// Run migrations
echo "🗄️ Running migrations...\n";
exec('php artisan migrate --force 2>&1', $migration_output, $migration_exit);

if ($migration_exit === 0) {
    echo "✅ Migrations completed successfully\n";
} else {
    echo "❌ Migration failed:\n";
    print_r($migration_output);
}

// Run seeds
echo "🌱 Running seeds...\n";
exec('php artisan db:seed --force 2>&1', $seed_output, $seed_exit);

if ($seed_exit === 0) {
    echo "✅ Seeds completed successfully\n";
} else {
    echo "❌ Seeding failed:\n";
    print_r($seed_output);
}

// Restart queue workers if any
echo "🔄 Restarting queue workers...\n";
exec('php artisan queue:restart', $queue_output);

echo "\n🎉 Deployment completed!\n";
echo "⚠️  Don't forget to delete this file after deployment!\n";
echo "</pre>";
?> 