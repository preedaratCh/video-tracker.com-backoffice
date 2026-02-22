<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Exception;

class TestS3Connection extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:s3';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test S3 connection and configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Testing S3 Connection...');
        $this->newLine();
        
        // Check environment variables
        $this->checkEnvironmentVariables();
        
        // Test S3 disk configuration
        $this->testS3Disk();
        
        // Test bucket access
        $this->testBucketAccess();
        
        // Test file upload
        $this->testFileUpload();
        
        $this->newLine();
        $this->info('✅ S3 Connection Test Completed!');
    }
    
    private function checkEnvironmentVariables()
    {
        $this->info('📋 Checking Environment Variables:');
        
        $required_vars = [
            'FILESYSTEM_DISK',
            'AWS_ACCESS_KEY_ID',
            'AWS_SECRET_ACCESS_KEY',
            'AWS_DEFAULT_REGION',
            'AWS_BUCKET'
        ];
        
        foreach ($required_vars as $var) {
            $value = env($var);
            if ($value) {
                $display_value = in_array($var, ['AWS_ACCESS_KEY_ID', 'AWS_SECRET_ACCESS_KEY']) 
                    ? substr($value, 0, 8) . '...' 
                    : $value;
                $this->line("  ✅ {$var}: {$display_value}");
            } else {
                $this->error("  ❌ {$var}: NOT SET");
            }
        }
        $this->newLine();
    }
    
    private function testS3Disk()
    {
        $this->info('🔧 Testing S3 Disk Configuration:');
        
        try {
            $disk = Storage::disk('s3');
            $config = $disk->getConfig();
            
            $this->line("  ✅ S3 Disk: Configured");
            $this->line("  ✅ Driver: {$config['driver']}");
            $this->line("  ✅ Region: {$config['region']}");
            $this->line("  ✅ Bucket: {$config['bucket']}");
            
        } catch (Exception $e) {
            $this->error("  ❌ S3 Disk Configuration Error: " . $e->getMessage());
            return false;
        }
        
        $this->newLine();
        return true;
    }
    
    private function testBucketAccess()
    {
        $this->info('🪣 Testing Bucket Access:');
        
        try {
            $disk = Storage::disk('s3');
            
            // Try to list files in bucket (this tests read permission)
            $files = $disk->files('/', true);
            $this->line("  ✅ Bucket Read Access: OK");
            $this->line("  ✅ Files in bucket: " . count($files));
            
        } catch (Exception $e) {
            $this->error("  ❌ Bucket Access Error: " . $e->getMessage());
            $this->line("  💡 Check your AWS credentials and bucket permissions");
            return false;
        }
        
        $this->newLine();
        return true;
    }
    
    private function testFileUpload()
    {
        $this->info('📤 Testing File Upload:');
        
        try {
            $disk = Storage::disk('s3');
            $testContent = 'This is a test file created at ' . now();
            $testFileName = 'test/connection-test-' . time() . '.txt';
            
            // Test upload
            $success = $disk->put($testFileName, $testContent, 'public');
            
            if ($success) {
                $this->line("  ✅ File Upload: SUCCESS");
                
                // Test file existence
                if ($disk->exists($testFileName)) {
                    $this->line("  ✅ File Exists Check: PASSED");
                    
                    // Get file URL
                    $url = $disk->url($testFileName);
                    $this->line("  ✅ File URL: {$url}");
                    
                    // Test download
                    $content = $disk->get($testFileName);
                    if ($content === $testContent) {
                        $this->line("  ✅ File Download: SUCCESS");
                    } else {
                        $this->error("  ❌ File Download: Content mismatch");
                    }
                    
                    // Clean up test file
                    $disk->delete($testFileName);
                    $this->line("  ✅ Cleanup: Test file deleted");
                    
                } else {
                    $this->error("  ❌ File Exists Check: FAILED");
                }
                
            } else {
                $this->error("  ❌ File Upload: FAILED");
            }
            
        } catch (Exception $e) {
            $this->error("  ❌ Upload Test Error: " . $e->getMessage());
            $this->line("  💡 Check your AWS permissions (s3:PutObject, s3:GetObject, s3:DeleteObject)");
            return false;
        }
        
        $this->newLine();
        return true;
    }
}
