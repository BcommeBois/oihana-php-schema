<?php

namespace xyz\oihana\schema\constants\traits\help;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\help\HelpGuideMatch} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\HelpTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $match[ HelpGuideMatch::MARKS ] = [ [ 22 , 26 ] ] ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\help
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait HelpGuideMatchTrait
{
    /**
     * The heading of the step the words are in, as the guide shows it. Null when they come before the first one.
     *
     * Related model property:
     *
     * ```php
     * public ?string $heading ;
     * ```
     */
    const string HEADING = 'heading' ;

    /**
     * Where the words found are in the extract : for each, where it starts and where it ends, in UTF-16 units.
     *
     * Related model property:
     *
     * ```php
     * public ?array $marks ;
     * ```
     */
    const string MARKS = 'marks' ;

    /**
     * The extract, a plain text.
     *
     * Related model property:
     *
     * ```php
     * public ?string $text ;
     * ```
     */
    const string TEXT = 'text' ;
}
