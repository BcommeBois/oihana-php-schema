<?php

namespace xyz\oihana\schema\medias;

use org\schema\Intangible;
use org\schema\Person;

use xyz\oihana\schema\constants\Oihana;
use xyz\oihana\schema\constants\traits\medias\MediaShareLinkTrait;
use xyz\oihana\schema\medias\traits\HasMediaShareTerms;

/**
 * The address that opens a folder or a media of a library to someone without an account : whoever holds it, or one
 * person only, who opens it with a code sent to their email address (`email`).
 *
 * What it opens is its `object`, a folder or a media, as its `additionalType` says. Its `additionalType`, its `name` and
 * its `url` come from `Thing` ; what it has in common with a share between accounts from {@see HasMediaShareTerms}.
 *
 * With the `deposit` role, it opens nothing : it takes files into a folder ({@see MediaDeposit}), `maxFiles` and
 * `maxTotalBytes` at most.
 *
 * **Two of its properties are secrets**, `password` and `salt`. They are declared because an application reads them to
 * check a visitor ; it never serves them. `hasPassword` says there is a password.
 *
 * ### Example
 * ```php
 * use org\schema\constants\Schema;
 * use xyz\oihana\schema\medias\MediaShareLink;
 *
 * $link = new MediaShareLink
 * ([
 *     Schema::ADDITIONAL_TYPE       => 'folder' ,
 *     Schema::NAME                  => 'Press kit' ,
 *     MediaShareLink::OBJECT        => '100042' ,
 *     MediaShareLink::CATALOGUE     => 'posters' ,
 *     MediaShareLink::EXPIRES       => '2030-01-31T00:00:00Z' ,
 *     MediaShareLink::CAN_DOWNLOAD  => true ,
 *     MediaShareLink::MAX_DOWNLOADS => 20 ,
 * ]);
 * ```
 *
 * @see MediaShare
 * @see MediaDeposit
 * @see MediaShareEvent
 *
 * @package xyz\oihana\schema\medias
 * @category Medias
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
class MediaShareLink extends Intangible
{
    use HasMediaShareTerms  ,
        MediaShareLinkTrait ;

    /**
     * The @context of the json-ld representation of the thing.
     */
    public const string CONTEXT = Oihana::SCHEMA ;

    /**
     * How many bytes were deposited through the link.
     *
     * @var int|null
     */
    public ?int $bytes ;

    /**
     * Whether what the link opens may be downloaded ; else it is only seen.
     *
     * @var bool|null
     */
    public ?bool $canDownload ;

    /**
     * Whether the caller may resume the link, when it is paused.
     *
     * @var bool|null
     */
    public ?bool $canResume ;

    /**
     * The closing of the folder the link was let into : another closing pauses the link.
     *
     * @var string|null
     */
    public ?string $closedDate ;

    /**
     * How many files were downloaded through the link.
     *
     * @var int|null
     */
    public ?int $downloads ;

    /**
     * The email address of the recipient of a personal link, who opens it with a code sent there. Null for a link
     * opened by whoever holds its address.
     *
     * @var string|null
     */
    public ?string $email ;

    /**
     * How many files were deposited through the link.
     *
     * @var int|null
     */
    public ?int $files ;

    /**
     * Whether the link asks for a password.
     *
     * @var bool|null
     */
    public ?bool $hasPassword ;

    /**
     * The date the link was last opened, null when it never was.
     *
     * @var string|null
     */
    public ?string $lastOpened ;

    /**
     * The most downloads the link gives, null without a cap.
     *
     * @var int|null
     */
    public ?int $maxDownloads ;

    /**
     * The most files the link takes, null without a cap.
     *
     * @var int|null
     */
    public ?int $maxFiles ;

    /**
     * The most bytes the link takes, all its files together, null without a cap.
     *
     * @var int|null
     */
    public ?int $maxTotalBytes ;

    /**
     * How many times the link was opened.
     *
     * @var int|null
     */
    public ?int $opened ;

    /**
     * The hash of the password of the link — never the password. **It is a secret** : an application reads it, and
     * never serves it.
     *
     * @var string|null
     */
    public ?string $password ;

    /**
     * Why the link is paused, null when it is not.
     *
     * @var string|null
     */
    public ?string $pauseReason ;

    /**
     * What makes the address of the link its own, drawn at random. **It is a secret** : an application reads it, and
     * never serves it.
     *
     * @var string|null
     */
    public ?string $salt ;

    /**
     * Who answers for a link to a closed folder : who made it there, or resumed it last.
     *
     * @var string|array<mixed>|Person|null
     */
    public null|string|array|Person $vouchedBy ;
}
