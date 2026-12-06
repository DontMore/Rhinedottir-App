<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabelSetting extends Model
{
    use HasFactory;

    protected $table = 'label_settings';

    protected $fillable = [
        'organization_guid',
        'paper_width',
        'paper_height',
        'orientation',
        'margin_top',
        'margin_bottom',
        'margin_left',
        'margin_right',
        'labels_per_row',
        'labels_per_column',
        'gap_horizontal',
        'gap_vertical',
        'show_border',
        'show_qr',
        'show_logo',
        'logo_path',
        'qr_size',
        'font_size',
    ];

    protected $casts = [
        'show_border' => 'boolean',
        'show_qr' => 'boolean',
        'show_logo' => 'boolean',
        'margin_top' => 'decimal:2',
        'margin_bottom' => 'decimal:2',
        'margin_left' => 'decimal:2',
        'margin_right' => 'decimal:2',
        'gap_horizontal' => 'decimal:2',
        'gap_vertical' => 'decimal:2',
    ];

    /**
     * Ambil setting untuk organisasi tertentu (fallback ke global jika tidak ada)
     */
    public static function getForOrganization(?string $organizationGuid = null): self
    {
        // Coba ambil setting spesifik organisasi
        $setting = self::where('organization_guid', $organizationGuid)->first();
        
        // Jika tidak ada, ambil setting global (organization_guid = null)
        if (!$setting) {
            $setting = self::whereNull('organization_guid')->first();
        }
        
        // Jika masih tidak ada, buat default
        if (!$setting) {
            $setting = self::create([
                'paper_width' => '100',
                'paper_height' => '50',
                'orientation' => 'landscape',
            ]);
        }
        
        return $setting;
    }

    /**
     * Konversi ukuran kertas ke format yang dimengerti DomPDF
     */
    public function getPaperSize(): array
    {
        // Konversi mm ke points (1mm = 2.83465 points)
        $width = $this->paper_width * 2.83465;
        $height = $this->paper_height * 2.83465;
        
        return [0, 0, $width, $height];
    }

    /**
     * Get preset ukuran kertas umum
     */
    public static function getPaperPresets(): array
    {
        return [
            'A4' => ['width' => '210', 'height' => '297'],
            'A5' => ['width' => '148', 'height' => '210'],
            'A6' => ['width' => '105', 'height' => '148'],
            'Letter' => ['width' => '216', 'height' => '279'],
            'Legal' => ['width' => '216', 'height' => '356'],
            'Label 100x50' => ['width' => '100', 'height' => '50'],
            'Label 100x150' => ['width' => '100', 'height' => '150'],
            'Label 50x25' => ['width' => '50', 'height' => '25'],
            'Label 80x40' => ['width' => '80', 'height' => '40'],
            'Custom' => ['width' => '0', 'height' => '0'],
        ];
    }
}