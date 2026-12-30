<?php

namespace xyz\oihana\schema\constants\traits\thesaurus;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\thesaurus\HelpSubjectTerm} schema entity.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\ThesaurusTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $term[ HelpSubjectTerm::POSITION ] = 1 ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\thesaurus
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait HelpSubjectTermTrait
{
    /**
     * The place of the subject among the others, the lowest first.
     *
     * Related model property:
     *
     * ```php
     * public ?int $position ;
     * ```
     */
    const string POSITION = 'position' ;
}
