<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Seed the client reviews shown on the home page.
     * Existing testimonials (matched by name) are left untouched so admin edits survive a re-seed.
     */
    public function run(): void
    {
        foreach ($this->testimonials() as $index => $testimonial) {
            Testimonial::firstOrCreate(['name' => $testimonial['name']], $testimonial + ['is_active' => true, 'sort_order' => $index + 1]);
        }
    }

    /**
     * @return list<array{name: string, role: string, quote: string}>
     */
    protected function testimonials(): array
    {
        return [
            ['name' => 'Mr. S. Pan', 'role' => 'Head of Accounts, DCIPL, Kolkata', 'quote' => 'NKFS helped us bring structure to our banking costs and working capital. Their guidance is practical, prompt and always in our interest.'],
            ['name' => 'Mr. K. Kundu', 'role' => 'MD & CEO, NLK Engineering, Kolkata', 'quote' => 'Over the past three years NKFS has been a dependable partner for our financial decisions. Their banking expertise has made a real difference.'],
            ['name' => 'Mr. U. Kundu', 'role' => 'CFO, NLK Engineering & Director, DCIPL', 'quote' => 'A partnership of two years built on trust. Clear advice, transparent communication and excellent follow-up on every issue.'],
        ];
    }
}
