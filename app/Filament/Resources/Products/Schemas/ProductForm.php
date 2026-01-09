<?php

namespace App\Filament\Resources\Products\Schemas;

use Dom\Text;
use App\Models\Category;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Product Name')
                    ->required()
                    ->maxLength(255),

                Select::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->required(),

                TextInput::make('description')
                    ->label('Product Description')
                    ->required()
                    ->maxLength(1000),
                    

                TextInput::make('price')
                    ->label('Product Price')
                    ->required()
                    ->numeric(),
    
                FileUpload::make('image')
                    ->label('Gambar Produk')
                    ->image()
                    ->directory('products')
                    ->disk('public')
                    ->maxSize(2048)
                    ->nullable(),
            
            ]);
    }
}
