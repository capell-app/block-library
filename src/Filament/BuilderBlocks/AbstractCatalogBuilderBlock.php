<?php

declare(strict_types=1);

namespace Capell\BlockLibrary\Filament\BuilderBlocks;

use Capell\Admin\Contracts\Widgets\FilamentWidget;
use Capell\BlockLibrary\Contracts\FilamentBuilderBlock;
use Capell\BlockLibrary\Enums\BlockAlignment;
use Capell\BlockLibrary\Enums\BlockColumnCount;
use Capell\BlockLibrary\Enums\BlockDividerStyle;
use Capell\BlockLibrary\Enums\BlockGalleryLayout;
use Capell\BlockLibrary\Enums\BlockHeadingLevel;
use Capell\BlockLibrary\Enums\BlockHeroLayout;
use Capell\BlockLibrary\Support\DefaultBlockCatalog;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Illuminate\Contracts\Support\Htmlable;

abstract class AbstractCatalogBuilderBlock implements FilamentBuilderBlock, FilamentWidget
{
    protected const string KEY = '';

    public static function getBuilderBlockName(): string
    {
        return static::KEY;
    }

    public static function getWidgetName(): string
    {
        return static::KEY;
    }

    public static function make(): Block
    {
        return Block::make(static::KEY)
            ->label(DefaultBlockCatalog::label(static::KEY))
            ->icon(DefaultBlockCatalog::icon(static::KEY))
            ->schema(static::schema());
    }

    /**
     * @return array<int, Component | Action | ActionGroup | string | Htmlable>
     */
    protected static function schema(): array
    {
        return [
            TextInput::make('title')
                ->label(__('capell-block-library::blocks.fields.title'))
                ->maxLength(160),
            Textarea::make('summary')
                ->label(__('capell-block-library::blocks.fields.summary'))
                ->rows(4),
            ...static::metaSchema(),
        ];
    }

    /**
     * @return array<int, Component | Action | ActionGroup | string | Htmlable>
     */
    protected static function metaSchema(): array
    {
        return match (static::KEY) {
            'accordion' => [
                static::itemsRepeater('items', [
                    TextInput::make('heading')->label(__('capell-block-library::blocks.fields.heading'))->required(),
                    Textarea::make('content')->label(__('capell-block-library::blocks.fields.content'))->rows(4),
                ]),
                Toggle::make('first_open')->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.first_open'))->label(__('capell-block-library::blocks.fields.first_open')),
            ],
            'call_to_action' => [
                Select::make('alignment')
                    ->label(__('capell-block-library::blocks.fields.alignment'))
                    ->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.alignment'))
                    ->options(BlockAlignment::class)
                    ->default(BlockAlignment::Center->value),
                static::actionsRepeater(),
            ],
            'comparison' => [
                static::itemsRepeater('columns', [
                    TextInput::make('heading')->label(__('capell-block-library::blocks.fields.heading'))->required(),
                    Textarea::make('description')->label(__('capell-block-library::blocks.fields.description'))->rows(3),
                    Toggle::make('highlighted')->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.highlighted'))->label(__('capell-block-library::blocks.fields.highlighted')),
                ]),
                static::itemsRepeater('rows', [
                    TextInput::make('label')->label(__('capell-block-library::blocks.fields.label'))->required(),
                    TextInput::make('values')->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.values'))->label(__('capell-block-library::blocks.fields.values')),
                ]),
            ],
            'content' => [],
            'counter' => [
                static::itemsRepeater('counters', [
                    TextInput::make('value')->label(__('capell-block-library::blocks.fields.value'))->required(),
                    TextInput::make('prefix')->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.prefix'))->label(__('capell-block-library::blocks.fields.prefix')),
                    TextInput::make('suffix')->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.suffix'))->label(__('capell-block-library::blocks.fields.suffix')),
                    TextInput::make('label')->label(__('capell-block-library::blocks.fields.label'))->required(),
                    Textarea::make('description')->label(__('capell-block-library::blocks.fields.description'))->rows(3),
                ]),
            ],
            'divider' => [
                Select::make('style')
                    ->label(__('capell-block-library::blocks.fields.style'))
                    ->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.style'))
                    ->options(BlockDividerStyle::class)
                    ->default(BlockDividerStyle::Line->value),
            ],
            'faq' => [
                static::itemsRepeater('questions', [
                    TextInput::make('question')->label(__('capell-block-library::blocks.fields.question'))->required(),
                    Textarea::make('answer')->label(__('capell-block-library::blocks.fields.answer'))->rows(4),
                ]),
                Toggle::make('first_open')->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.first_open'))->label(__('capell-block-library::blocks.fields.first_open')),
            ],
            'features' => [
                static::columnsSelect(),
                static::itemsRepeater('features', [
                    TextInput::make('heading')->label(__('capell-block-library::blocks.fields.heading'))->required(),
                    Textarea::make('description')->label(__('capell-block-library::blocks.fields.description'))->rows(3),
                    TextInput::make('url')->label(__('capell-block-library::blocks.fields.url')),
                ]),
            ],
            'gallery' => [
                ...BuilderBlockMediaFields::uploads(),
                Select::make('layout')
                    ->label(__('capell-block-library::blocks.fields.layout'))
                    ->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.gallery_layout'))
                    ->options(BlockGalleryLayout::class)
                    ->default(BlockGalleryLayout::Grid->value),
                static::columnsSelect(),
                static::itemsRepeater('images', [
                    BuilderBlockMediaFields::image(),
                    TextInput::make('caption')->label(__('capell-block-library::blocks.fields.caption'))->maxLength(200),
                ]),
            ],
            'hero' => [
                Select::make('layout')
                    ->label(__('capell-block-library::blocks.fields.layout'))
                    ->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.hero_layout'))
                    ->options(BlockHeroLayout::class)
                    ->default(BlockHeroLayout::Centered->value),
                ...BuilderBlockMediaFields::uploads(),
                BuilderBlockMediaFields::image('media_key'),
                Select::make('alignment')
                    ->label(__('capell-block-library::blocks.fields.alignment'))
                    ->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.alignment'))
                    ->options(BlockAlignment::class)
                    ->default(BlockAlignment::Center->value),
                Select::make('heading_level')
                    ->label(__('capell-block-library::blocks.fields.heading_level'))
                    ->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.heading_level'))
                    ->options(BlockHeadingLevel::class)
                    ->default(BlockHeadingLevel::One->value)
                    ->required(),
                TextInput::make('button_label')
                    ->label(__('capell-block-library::blocks.fields.button_label'))
                    ->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.button_label'))
                    ->maxLength(60),
                TextInput::make('url')->label(__('capell-block-library::blocks.fields.url')),
            ],
            'logos' => [
                ...BuilderBlockMediaFields::uploads(),
                static::columnsSelect(default: '4'),
                static::itemsRepeater('logos', [
                    BuilderBlockMediaFields::image(),
                    TextInput::make('name')->label(__('capell-block-library::blocks.fields.name'))->required(),
                    TextInput::make('url')->label(__('capell-block-library::blocks.fields.url')),
                ]),
            ],
            'media_split' => [
                ...BuilderBlockMediaFields::uploads(),
                BuilderBlockMediaFields::image('media_key'),
                Select::make('media_position')
                    ->label(__('capell-block-library::blocks.fields.media_position'))
                    ->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.media_position'))
                    ->options([
                        'right' => __('capell-block-library::blocks.fields.media_position_right'),
                        'left' => __('capell-block-library::blocks.fields.media_position_left'),
                    ])
                    ->default('right'),
                TextInput::make('button_label')
                    ->label(__('capell-block-library::blocks.fields.button_label'))
                    ->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.button_label'))
                    ->maxLength(60),
                TextInput::make('url')->label(__('capell-block-library::blocks.fields.url')),
            ],
            'newsletter' => [
                TextInput::make('button_label')
                    ->label(__('capell-block-library::blocks.fields.button_label'))
                    ->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.newsletter_button_label'))
                    ->maxLength(60),
                TextInput::make('url')
                    ->label(__('capell-block-library::blocks.fields.url'))
                    ->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.newsletter_url')),
                TextInput::make('note')
                    ->label(__('capell-block-library::blocks.fields.note'))
                    ->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.newsletter_note'))
                    ->maxLength(200),
            ],
            'pricing' => [
                static::itemsRepeater('plans', [
                    TextInput::make('name')->label(__('capell-block-library::blocks.fields.name'))->required(),
                    TextInput::make('price')->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.price'))->label(__('capell-block-library::blocks.fields.price'))->required(),
                    TextInput::make('period')->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.period'))->label(__('capell-block-library::blocks.fields.period')),
                    Textarea::make('description')->label(__('capell-block-library::blocks.fields.description'))->rows(3),
                    Textarea::make('features')->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.features'))->label(__('capell-block-library::blocks.fields.features'))->rows(5),
                    Toggle::make('highlighted')->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.highlighted'))->label(__('capell-block-library::blocks.fields.highlighted')),
                    TextInput::make('action_label')->label(__('capell-block-library::blocks.fields.action_label')),
                    TextInput::make('action_url')->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.action_url'))->label(__('capell-block-library::blocks.fields.action_url')),
                ]),
            ],
            'stats' => [
                static::columnsSelect(default: '4'),
                static::itemsRepeater('stats', [
                    TextInput::make('value')->label(__('capell-block-library::blocks.fields.value'))->required(),
                    TextInput::make('label')->label(__('capell-block-library::blocks.fields.label'))->required(),
                    Textarea::make('description')->label(__('capell-block-library::blocks.fields.description'))->rows(3),
                ]),
            ],
            'table' => [
                TextInput::make('caption')->label(__('capell-block-library::blocks.fields.caption')),
                static::itemsRepeater('headers', [
                    TextInput::make('label')->label(__('capell-block-library::blocks.fields.label'))->required(),
                ]),
                static::itemsRepeater('rows', [
                    TextInput::make('cells')->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.cells'))->label(__('capell-block-library::blocks.fields.cells'))->required(),
                ]),
            ],
            'tabs' => [
                static::itemsRepeater('tabs', [
                    TextInput::make('label')->label(__('capell-block-library::blocks.fields.label'))->required(),
                    Textarea::make('content')->label(__('capell-block-library::blocks.fields.content'))->rows(4),
                ]),
            ],
            'team' => [
                ...BuilderBlockMediaFields::uploads(),
                static::columnsSelect(),
                static::itemsRepeater('members', [
                    BuilderBlockMediaFields::image(),
                    TextInput::make('name')->label(__('capell-block-library::blocks.fields.name'))->required(),
                    TextInput::make('role')->label(__('capell-block-library::blocks.fields.role')),
                    Textarea::make('bio')->label(__('capell-block-library::blocks.fields.bio'))->rows(3),
                    TextInput::make('url')->label(__('capell-block-library::blocks.fields.url')),
                ]),
            ],
            'testimonial' => [
                Textarea::make('quote')->label(__('capell-block-library::blocks.fields.quote'))->rows(4),
                TextInput::make('author')->label(__('capell-block-library::blocks.fields.author')),
                TextInput::make('role')->label(__('capell-block-library::blocks.fields.role')),
            ],
            'timeline' => [
                static::itemsRepeater('milestones', [
                    TextInput::make('date')->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.date'))->label(__('capell-block-library::blocks.fields.date')),
                    TextInput::make('heading')->label(__('capell-block-library::blocks.fields.heading'))->required(),
                    Textarea::make('description')->label(__('capell-block-library::blocks.fields.description'))->rows(3),
                ]),
            ],
            default => [],
        };
    }

    /**
     * @param  array<int, Component | Action | ActionGroup | string | Htmlable>  $schema
     */
    protected static function itemsRepeater(string $name, array $schema): Repeater
    {
        return Repeater::make($name)
            ->label(__('capell-block-library::blocks.fields.' . $name))
            ->schema($schema)
            ->reorderable()
            ->collapsible();
    }

    protected static function columnsSelect(string $default = BlockColumnCount::Three->value): Select
    {
        return Select::make('columns')
            ->label(__('capell-block-library::blocks.fields.columns'))
            ->helperText(__('capell-block-library::helpers.AbstractCatalogBuilderBlock.columns'))
            ->options(BlockColumnCount::class)
            ->default($default);
    }

    protected static function actionsRepeater(): Repeater
    {
        return static::itemsRepeater('actions', [
            TextInput::make('label')->label(__('capell-block-library::blocks.fields.label'))->required(),
            TextInput::make('url')->label(__('capell-block-library::blocks.fields.url')),
        ]);
    }
}
