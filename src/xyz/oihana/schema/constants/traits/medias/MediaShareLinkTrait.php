<?php

namespace xyz\oihana\schema\constants\traits\medias;

/**
 * Defines the custom property names of the {@see \xyz\oihana\schema\medias\MediaShareLink} schema entity.
 *
 * The names it has in common with a share come from {@see MediaShareTermsTrait} ; its `additionalType` from `Thing`.
 *
 * Aggregated, through {@see \xyz\oihana\schema\constants\traits\MediasTrait}, into the global
 * {@see \xyz\oihana\schema\constants\Oihana} constants class.
 *
 * ```php
 * $link[ MediaShareLink::MAX_DOWNLOADS ] = 20 ;
 * ```
 *
 * @package xyz\oihana\schema\constants\traits\medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait MediaShareLinkTrait
{
    use MediaShareTermsTrait ;

    /**
     * How many bytes were deposited through the link.
     *
     * Related model property:
     *
     * ```php
     * public ?int $bytes ;
     * ```
     */
    const string BYTES = 'bytes' ;

    /**
     * Whether what the link opens may be downloaded ; else it is only seen.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $canDownload ;
     * ```
     */
    const string CAN_DOWNLOAD = 'canDownload' ;

    /**
     * Whether the caller may resume the link, when it is paused.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $canResume ;
     * ```
     */
    const string CAN_RESUME = 'canResume' ;

    /**
     * The closing of the folder the link was let into : another closing pauses the link.
     *
     * Related model property:
     *
     * ```php
     * public ?string $closedDate ;
     * ```
     */
    const string CLOSED_DATE = 'closedDate' ;

    /**
     * How many files were downloaded through the link.
     *
     * Related model property:
     *
     * ```php
     * public ?int $downloads ;
     * ```
     */
    const string DOWNLOADS = 'downloads' ;

    /**
     * The email address of the recipient of a personal link, who opens it with a code sent there. Null for a link
     * opened by whoever holds its address.
     *
     * Related model property:
     *
     * ```php
     * public ?string $email ;
     * ```
     */
    const string EMAIL = 'email' ;

    /**
     * How many files were deposited through the link.
     *
     * Related model property:
     *
     * ```php
     * public ?int $files ;
     * ```
     */
    const string FILES = 'files' ;

    /**
     * Whether the link asks for a password.
     *
     * Related model property:
     *
     * ```php
     * public ?bool $hasPassword ;
     * ```
     */
    const string HAS_PASSWORD = 'hasPassword' ;

    /**
     * The date the link was last opened, null when it never was.
     *
     * Related model property:
     *
     * ```php
     * public ?string $lastOpened ;
     * ```
     */
    const string LAST_OPENED = 'lastOpened' ;

    /**
     * The most downloads the link gives, null without a cap.
     *
     * Related model property:
     *
     * ```php
     * public ?int $maxDownloads ;
     * ```
     */
    const string MAX_DOWNLOADS = 'maxDownloads' ;

    /**
     * The most files the link takes, null without a cap.
     *
     * Related model property:
     *
     * ```php
     * public ?int $maxFiles ;
     * ```
     */
    const string MAX_FILES = 'maxFiles' ;

    /**
     * The most bytes the link takes, all its files together, null without a cap.
     *
     * Related model property:
     *
     * ```php
     * public ?int $maxTotalBytes ;
     * ```
     */
    const string MAX_TOTAL_BYTES = 'maxTotalBytes' ;

    /**
     * How many times the link was opened.
     *
     * Related model property:
     *
     * ```php
     * public ?int $opened ;
     * ```
     */
    const string OPENED = 'opened' ;

    /**
     * The hash of the password of the link — never the password. **It is a secret** : an application reads it, and
     * never serves it.
     *
     * Related model property:
     *
     * ```php
     * public ?string $password ;
     * ```
     */
    const string PASSWORD = 'password' ;

    /**
     * Why the link is paused, null when it is not.
     *
     * Related model property:
     *
     * ```php
     * public ?string $pauseReason ;
     * ```
     */
    const string PAUSE_REASON = 'pauseReason' ;

    /**
     * What makes the address of the link its own, drawn at random. **It is a secret** : an application reads it, and
     * never serves it.
     *
     * Related model property:
     *
     * ```php
     * public ?string $salt ;
     * ```
     */
    const string SALT = 'salt' ;

    /**
     * Who answers for a link to a closed folder : who made it there, or resumed it last.
     *
     * Related model property:
     *
     * ```php
     * public null|string|array|Person $vouchedBy ;
     * ```
     */
    const string VOUCHED_BY = 'vouchedBy' ;
}
