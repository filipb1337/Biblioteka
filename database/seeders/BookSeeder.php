<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'Lalka', 'author' => 'Bolesław Prus', 'published_year' => 1890],
            ['title' => 'Quo Vadis', 'author' => 'Henryk Sienkiewicz', 'published_year' => 1896],
            ['title' => 'Pan Tadeusz', 'author' => 'Adam Mickiewicz', 'published_year' => 1834],
            ['title' => 'Ferdydurke', 'author' => 'Witold Gombrowicz', 'published_year' => 1937],
            ['title' => 'Chłopi', 'author' => 'Władysław Reymont', 'published_year' => 1904],
            ['title' => 'Przedwiośnie', 'author' => 'Stefan Żeromski', 'published_year' => 1924],
            ['title' => 'Ludzie bezdomni', 'author' => 'Stefan Żeromski', 'published_year' => 1900],
            ['title' => 'Granica', 'author' => 'Zofia Nałkowska', 'published_year' => 1935],
            ['title' => 'Medaliony', 'author' => 'Zofia Nałkowska', 'published_year' => 1946],
            ['title' => 'Kamienie na szaniec', 'author' => 'Aleksander Kamiński', 'published_year' => 1943],

            ['title' => 'Solaris', 'author' => 'Stanisław Lem', 'published_year' => 1961],
            ['title' => 'Cyberiada', 'author' => 'Stanisław Lem', 'published_year' => 1965],
            ['title' => 'Bajki robotów', 'author' => 'Stanisław Lem', 'published_year' => 1964],
            ['title' => 'Dzienniki gwiazdowe', 'author' => 'Stanisław Lem', 'published_year' => 1957],
            ['title' => 'Niezwyciężony', 'author' => 'Stanisław Lem', 'published_year' => 1964],
            ['title' => 'Ostatnie życzenie', 'author' => 'Andrzej Sapkowski', 'published_year' => 1993],
            ['title' => 'Miecz przeznaczenia', 'author' => 'Andrzej Sapkowski', 'published_year' => 1992],
            ['title' => 'Krew elfów', 'author' => 'Andrzej Sapkowski', 'published_year' => 1994],
            ['title' => 'Czas pogardy', 'author' => 'Andrzej Sapkowski', 'published_year' => 1995],
            ['title' => 'Chrzest ognia', 'author' => 'Andrzej Sapkowski', 'published_year' => 1996],

            ['title' => 'Potop', 'author' => 'Henryk Sienkiewicz', 'published_year' => 1886],
            ['title' => 'Ogniem i mieczem', 'author' => 'Henryk Sienkiewicz', 'published_year' => 1884],
            ['title' => 'Pan Wołodyjowski', 'author' => 'Henryk Sienkiewicz', 'published_year' => 1888],
            ['title' => 'Krzyżacy', 'author' => 'Henryk Sienkiewicz', 'published_year' => 1900],
            ['title' => 'W pustyni i w puszczy', 'author' => 'Henryk Sienkiewicz', 'published_year' => 1911],
            ['title' => 'Zemsta', 'author' => 'Aleksander Fredro', 'published_year' => 1834],
            ['title' => 'Dziady', 'author' => 'Adam Mickiewicz', 'published_year' => 1823],
            ['title' => 'Kordian', 'author' => 'Juliusz Słowacki', 'published_year' => 1834],
            ['title' => 'Balladyna', 'author' => 'Juliusz Słowacki', 'published_year' => 1839],
            ['title' => 'Nie-Boska komedia', 'author' => 'Zygmunt Krasiński', 'published_year' => 1835],

            ['title' => 'Moralność pani Dulskiej', 'author' => 'Gabriela Zapolska', 'published_year' => 1906],
            ['title' => 'Sklepy cynamonowe', 'author' => 'Bruno Schulz', 'published_year' => 1934],
            ['title' => 'Sanatorium pod Klepsydrą', 'author' => 'Bruno Schulz', 'published_year' => 1937],
            ['title' => 'Trans-Atlantyk', 'author' => 'Witold Gombrowicz', 'published_year' => 1953],
            ['title' => 'Pornografia', 'author' => 'Witold Gombrowicz', 'published_year' => 1960],
            ['title' => 'Pamiętnik z powstania warszawskiego', 'author' => 'Miron Białoszewski', 'published_year' => 1970],
            ['title' => 'Inny świat', 'author' => 'Gustaw Herling-Grudziński', 'published_year' => 1951],
            ['title' => 'Zdążyć przed Panem Bogiem', 'author' => 'Hanna Krall', 'published_year' => 1977],
            ['title' => 'Cesarz', 'author' => 'Ryszard Kapuściński', 'published_year' => 1978],
            ['title' => 'Heban', 'author' => 'Ryszard Kapuściński', 'published_year' => 1998],

            ['title' => 'Bieguni', 'author' => 'Olga Tokarczuk', 'published_year' => 2007],
            ['title' => 'Prawiek i inne czasy', 'author' => 'Olga Tokarczuk', 'published_year' => 1996],
            ['title' => 'Dom dzienny, dom nocny', 'author' => 'Olga Tokarczuk', 'published_year' => 1998],
            ['title' => 'Empuzjon', 'author' => 'Olga Tokarczuk', 'published_year' => 2022],
            ['title' => 'Gnój', 'author' => 'Wojciech Kuczok', 'published_year' => 2003],
            ['title' => 'Madame', 'author' => 'Antoni Libera', 'published_year' => 1998],
            ['title' => 'Weiser Dawidek', 'author' => 'Paweł Huelle', 'published_year' => 1987],
            ['title' => 'Hanemann', 'author' => 'Stefan Chwin', 'published_year' => 1995],
            ['title' => 'Lubiewo', 'author' => 'Michał Witkowski', 'published_year' => 2005],
            ['title' => 'Wojna polsko-ruska pod flagą biało-czerwoną', 'author' => 'Dorota Masłowska', 'published_year' => 2002],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
    [
        'title' => $book['title'],
        'author' => $book['author'],
    ],
    [
        'title' => $book['title'],
        'author' => $book['author'],
        'published_year' => $book['published_year'],
        'description' => 'książka dodana przez seeder.',
    ]
);
        }
    }
}