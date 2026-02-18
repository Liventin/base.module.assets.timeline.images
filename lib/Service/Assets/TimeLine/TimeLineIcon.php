<?php

namespace Base\Module\Service\Assets\TimeLine;

interface TimeLineIcon
{
    final public const WIDTH = 20;
    final public const HEIGHT = 20;
    final public const MIME = 'image/png';
    final public const TYPE = TimeLineImagesService::TYPE_ICON;

    public static function getCode(): string;
    public static function getFilePath(): string;
}