<?php

namespace xyz\oihana\schema\medias\traits;

use oihana\reflect\attributes\HydrateWith;

use org\schema\creativeWork\MediaObject as SchemaMediaObject;
use org\schema\Person;

use xyz\oihana\schema\medias\MediaCatalogue;
use xyz\oihana\schema\medias\MediaFolder;

/**
 * Provides what a share and a share link of a media library have in common : what is shared, by whom, what it gives,
 * until when, and the emails that tell it.
 *
 * The companion property name constants live in
 * {@see \xyz\oihana\schema\constants\traits\medias\MediaShareTermsTrait}.
 *
 * @package xyz\oihana\schema\medias\traits
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.6.0
 */
trait HasMediaShareTerms
{
    /**
     * Who made the share.
     *
     * @var string|array<mixed>|Person|null
     */
    public null|string|array|Person $author ;

    /**
     * The catalogue of what is shared : a key, a projected array or a hydrated catalogue.
     *
     * @var string|array<mixed>|MediaCatalogue|null
     */
    #[ HydrateWith( MediaCatalogue::class ) ]
    public null|string|array|MediaCatalogue $catalogue ;

    /**
     * The date the share ends, null for none.
     *
     * @var string|null
     */
    public ?string $expires ;

    /**
     * The date an email about the share was last asked for, before it left.
     *
     * @var string|null
     */
    public ?string $mailAsked ;

    /**
     * What became of the last email asked for (`pending`, `sent`, `failed`), null when none was.
     *
     * @var string|null
     */
    public ?string $mailStatus ;

    /**
     * The date the last email about the share left, null when none did.
     *
     * @var string|null
     */
    public ?string $notified ;

    /**
     * What is shared, a folder or a media : its key, a projected array or a hydrated resource.
     *
     * @var string|array<mixed>|MediaFolder|SchemaMediaObject|null
     */
    public null|string|array|MediaFolder|SchemaMediaObject $object ;

    /**
     * What the share gives of its object : `view`, `contribute` or `manage` for a user or a role ; `view` or `deposit` for
     * a link. `deposit` sends files to a folder, and sees nothing of it.
     *
     * @var string|null
     */
    public ?string $role ;

    /**
     * Whether the share still holds (`active`, `paused`, `expired`…).
     *
     * @var string|null
     */
    public ?string $status ;
}
