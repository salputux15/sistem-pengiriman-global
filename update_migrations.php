<?php

$dir = __DIR__ . '/database/migrations';
$files = scandir($dir);

$schemas = [
    'countries' => '
            $table->id();
            $table->string("name");
            $table->string("code")->unique();
            $table->decimal("gdp", 15, 2)->nullable();
            $table->decimal("inflation", 5, 2)->nullable();
            $table->bigInteger("population")->nullable();
            $table->string("currency")->nullable();
            $table->string("region")->nullable();
            $table->string("language")->nullable();
            $table->timestamps();
    ',
    'risk_scores' => '
            $table->id();
            $table->foreignId("country_id")->constrained()->onDelete("cascade");
            $table->decimal("weather_risk", 5, 2)->nullable();
            $table->decimal("inflation_risk", 5, 2)->nullable();
            $table->decimal("exchange_rate_risk", 5, 2)->nullable();
            $table->decimal("news_risk", 5, 2)->nullable();
            $table->decimal("total_risk", 5, 2)->nullable();
            $table->timestamps();
    ',
    'news_caches' => '
            $table->id();
            $table->string("country_code")->index();
            $table->string("title");
            $table->text("description")->nullable();
            $table->string("url");
            $table->string("category")->nullable();
            $table->string("sentiment")->nullable();
            $table->decimal("sentiment_score", 5, 2)->nullable();
            $table->timestamp("published_at")->nullable();
            $table->timestamps();
    ',
    'ports' => '
            $table->id();
            $table->string("name");
            $table->string("country_code");
            $table->decimal("latitude", 10, 7)->nullable();
            $table->decimal("longitude", 10, 7)->nullable();
            $table->timestamps();
    ',
    'watchlists' => '
            $table->id();
            $table->foreignId("user_id")->constrained()->onDelete("cascade");
            $table->string("country_code");
            $table->timestamps();
    ',
    'articles' => '
            $table->id();
            $table->string("title");
            $table->text("content");
            $table->string("author")->nullable();
            $table->timestamps();
    ',
    'positive_words' => '
            $table->id();
            $table->string("word")->unique();
            $table->timestamps();
    ',
    'negative_words' => '
            $table->id();
            $table->string("word")->unique();
            $table->timestamps();
    ',
];

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === "php") {
        $content = file_get_contents("$dir/$file");
        foreach ($schemas as $table => $schema) {
            if (strpos($file, "create_{$table}_table") !== false) {
                $search = "Schema::create('$table', function (Blueprint \$table) {\n            \$table->id();\n            \$table->timestamps();\n        });";
                $replace = "Schema::create('$table', function (Blueprint \$table) {{$schema}        });";
                $content = str_replace($search, $replace, $content);
                file_put_contents("$dir/$file", $content);
                echo "Updated $file\n";
            }
        }
    }
}
echo "Done\n";
