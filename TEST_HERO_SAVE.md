# 🔧 Test Hero Banner Save dengan CSRF Token

## Masalah
Error 500 saat simpan hero banner, dan 419 (CSRF token mismatch) saat test via curl.

---

## ✅ Solusi - Test Langsung via Artisan:

### Step 1: Simulasi Upload File Valid
```bash
cd /home/u77oazzk/public_html/educate

/opt/cpanel/ea-php84/root/usr/bin/php artisan tinker --execute="
use Illuminate\Http\UploadedFile;
use App\Models\HomepageSection;
use Illuminate\Support\Facades\Storage;

\$section = HomepageSection::where('section_type', 'hero')->first();

if(\$section) {
    // Buat fake image yang valid
    \$tmpFile = tempnam(sys_get_temp_dir(), 'test');
    imagepng(imagecreatetruecolor(10, 10), \$tmpFile);
    
    \$file = new UploadedFile(
        \$tmpFile,
        'test-hero.png',
        'image/png',
        null,
        true
    );
    
    echo 'Testing update with file upload...' . PHP_EOL;
    
    try {
        // Manual call ke controller
        \$controller = new \App\Http\Controllers\Admin\HomepageSectionController();
        
        // Buat request dengan file
        \$request = \Illuminate\Http\Request::create(
            '/admin/beranda/' . \$section->id,
            'PUT'
        );
        \$request->merge([
            'title' => \$section->title,
            'order_position' => \$section->order_position,
            'is_active' => true,
        ]);
        \$request->files->set('image', \$file);
        \$request->headers->set('Content-Type', 'multipart/form-data');
        
        \$response = \$controller->update(\$request, \$section);
        echo 'SUCCESS! Response status: ' . \$response->getStatusCode() . PHP_EOL;
    } catch(Exception \$e) {
        echo 'ERROR: ' . \$e->getMessage() . PHP_EOL;
        echo 'FILE: ' . \$e->getFile() . ':' . \$e->getLine() . PHP_EOL;
    }
    
    unlink(\$tmpFile);
} else {
    echo 'No hero section found' . PHP_EOL;
}
"
```

### Step 2: Cek Log Setelah Test
```bash
tail -30 storage/logs/laravel.log
```

Kirim output dari **Step 1**! 🙏
