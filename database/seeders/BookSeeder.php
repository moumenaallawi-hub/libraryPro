<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $sciFi = Category::where('name_en', 'Sci-Fi & Politics')->first()?->id ?? 1;
        $magical = Category::where('name_en', 'Magical Realism')->first()?->id ?? 1;
        $drama = Category::where('name_en', 'Drama & Human Books')->first()?->id ?? 1;
        $psych = Category::where('name_en', 'Psychology')->first()?->id ?? 1;

        $books = [
            [
                'category_id' => $sciFi,
                'title' => '1984',
                'title_en' => '1984',
                'author' => 'جورج أورويل',
                'author_en' => 'George Orwell',
                'description' => 'رواية ديستوبية شهيرة تستعرض مجتمعاً تحكمه المراقبة الشاملة والسيطرة على الحقيقة.',
                'description_en' => 'A classic dystopian novel exploring totalitarian surveillance and the manipulation of truth.',
                'price' => 1500,
                'quantity' => 5,
                'page_count' => 328,
                'publication_year' => 1949,
                'rating' => 4.8,
            ],
            [
                'category_id' => $magical,
                'title' => 'مائة عام من العزلة',
                'title_en' => 'One Hundred Years of Solitude',
                'author' => 'غابرييل غارثيا ماركيز',
                'author_en' => 'Gabriel García Márquez',
                'description' => 'ملحمة أدبية تروي قصة سبعة أجيال من عائلة بوينديا في بلدة ماكوندو الخيالية.',
                'description_en' => 'A landmark novel chronicling seven generations of the Buendía family in the town of Macondo.',
                'price' => 1400,
                'quantity' => 4,
                'page_count' => 417,
                'publication_year' => 1967,
                'rating' => 4.7,
            ],
            [
                'category_id' => $drama,
                'title' => 'الجريمة والعقاب',
                'title_en' => 'Crime and Punishment',
                'author' => 'فيودور دوستويفسكي',
                'author_en' => 'Fyodor Dostoevsky',
                'description' => 'تحفة نفسية وفلسفية تتعمق في الصراع الأخلاقي والندم الإنساني في بطرسبورغ.',
                'description_en' => 'A psychological masterpiece delving into moral conflict, guilt, and redemption in St. Petersburg.',
                'price' => 1600,
                'quantity' => 3,
                'page_count' => 671,
                'publication_year' => 1866,
                'rating' => 4.9,
            ],
            [
                'category_id' => $psych,
                'title' => 'الإنسان يبحث عن المعنى',
                'title_en' => "Man's Search for Meaning",
                'author' => 'فيكتور فرانكل',
                'author_en' => 'Viktor E. Frankl',
                'description' => 'تأملات نفسية عميقة حول الصمود البشري وإيجاد المعنى في أصعب الظروف.',
                'description_en' => 'Profound psychological insights on human resilience and finding purpose amidst adversity.',
                'price' => 1200,
                'quantity' => 6,
                'page_count' => 184,
                'publication_year' => 1946,
                'rating' => 4.8,
            ],
        ];

        foreach ($books as $book) {
            Book::firstOrCreate(['title' => $book['title']], $book);
        }
    }
}