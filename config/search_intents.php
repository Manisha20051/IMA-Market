<?php

/**
 * Search intent map: query → allowed categories & product types.
 * Prevents "kurta" from returning shirts or electronics.
 */
return [
    'kurta' => [
        'aliases'       => ['kurta', 'kurti', 'kurtas', 'kurtis', 'kurthi', 'kurt'],
        'category_slugs'=> ['women-kurtas', 'men-ethnic'],
        'product_types' => ['kurta', 'kurti'],
        'title_keywords'=> ['kurta', 'kurti', 'chikankari'],
    ],
    'shirt' => [
        'aliases'       => ['shirt', 'shirts', 'formal shirt', 'casual shirt', 'linen shirt'],
        'category_slugs'=> ['men-shirts'],
        'product_types' => ['shirt'],
        'title_keywords'=> ['shirt', 'oxford', 'linen', 'formal', 'chambray', 'flannel'],
        'exclude_types' => ['kurta', 'kurti', 'tshirt', 'tee'],
    ],
    'tshirt' => [
        'aliases'       => ['tshirt', 't-shirt', 'tee', 'tees', 'polo'],
        'category_slugs'=> ['men-tshirts'],
        'product_types' => ['tshirt', 'tee'],
        'title_keywords'=> ['tshirt', 't-shirt', 'tee', 'polo', 'henley'],
        'exclude_types' => ['shirt', 'kurta'],
    ],
    'crop_top' => [
        'aliases'       => ['crop top', 'crop-top', 'croptop', 'crop tops'],
        'category_slugs'=> ['women-tops'],
        'product_types' => ['crop-top', 'top'],
        'title_keywords'=> ['crop', 'top', 'blouse', 'camisole', 'tank'],
        'exclude_types' => ['phone', 'laptop', 'sneaker'],
    ],
    'top' => [
        'aliases'       => ['top', 'tops', 'blouse', 'western top'],
        'category_slugs'=> ['women-tops'],
        'product_types' => ['top', 'crop-top', 'blouse'],
        'title_keywords'=> ['top', 'blouse', 'camisole', 'tank', 'bardot', 'peplum'],
    ],
    'dress' => [
        'aliases'       => ['dress', 'dresses', 'gown', 'maxi', 'midi'],
        'category_slugs'=> ['women-dresses'],
        'product_types' => ['dress'],
        'title_keywords'=> ['dress', 'maxi', 'midi', 'gown', 'frock', 'bodycon'],
    ],
    'saree' => [
        'aliases'       => ['saree', 'sari', 'sarees'],
        'category_slugs'=> ['women-sarees', 'women-ethnic'],
        'product_types' => ['saree'],
        'title_keywords'=> ['saree', 'sari', 'banarasi', 'silk saree'],
    ],
    'jeans' => [
        'aliases'       => ['jeans', 'denim', 'jeggings'],
        'category_slugs'=> ['men-jeans', 'women-jeans'],
        'product_types' => ['jeans'],
        'title_keywords'=> ['jeans', 'denim', 'jegging'],
    ],
    'hoodie' => [
        'aliases'       => ['hoodie', 'hoodies', 'sweatshirt', 'jacket'],
        'category_slugs'=> ['men-hoodies', 'men-jackets'],
        'product_types' => ['hoodie', 'jacket', 'sweatshirt'],
        'title_keywords'=> ['hoodie', 'sweatshirt', 'jacket', 'bomber', 'puffer'],
    ],
    'sneakers' => [
        'aliases'       => ['sneaker', 'sneakers', 'sports shoe', 'running shoe', 'trainers'],
        'category_slugs'=> ['sneakers', 'sports-shoes', 'shoes'],
        'product_types' => ['sneakers', 'shoes', 'footwear'],
        'title_keywords'=> ['sneaker', 'running', 'sports shoe', 'trainer', 'athletic'],
        'exclude_types' => ['shirt', 'kurta', 'phone'],
    ],
    'shoes' => [
        'aliases'       => ['shoe', 'shoes', 'footwear', 'loafer', 'heel', 'heels', 'boot', 'boots'],
        'category_slugs'=> ['shoes', 'sneakers', 'formal-shoes', 'sandals', 'boots', 'sports-shoes'],
        'product_types' => ['shoes', 'sneakers', 'footwear'],
        'title_keywords'=> ['shoe', 'sneaker', 'loafer', 'heel', 'sandal', 'boot', 'footwear'],
    ],
    'watch' => [
        'aliases'       => ['watch', 'watches', 'smartwatch', 'wristwatch'],
        'category_slugs'=> ['watches'],
        'product_types' => ['watch'],
        'title_keywords'=> ['watch', 'smartwatch', 'chronograph', 'timepiece'],
    ],
    'phone' => [
        'aliases'       => ['phone', 'phones', 'smartphone', 'mobile'],
        'category_slugs'=> ['smartphones', 'electronics'],
        'product_types' => ['electronics', 'phone'],
        'title_keywords'=> ['phone', 'smartphone', 'mobile', 'iphone', 'samsung'],
    ],
    'laptop' => [
        'aliases'       => ['laptop', 'laptops', 'notebook'],
        'category_slugs'=> ['laptops', 'electronics'],
        'product_types' => ['electronics', 'laptop'],
        'title_keywords'=> ['laptop', 'notebook', 'macbook'],
    ],
    'headphones' => [
        'aliases'       => ['headphone', 'headphones', 'earphone', 'earbuds', 'earbud'],
        'category_slugs'=> ['headphones', 'electronics'],
        'product_types' => ['electronics', 'headphones'],
        'title_keywords'=> ['headphone', 'earphone', 'earbud', 'headset'],
    ],
];
