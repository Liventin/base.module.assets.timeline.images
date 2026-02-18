<?php

namespace Base\Module\Service\Assets\TimeLine;

interface TimeLineLogo
{
    final public const WIDTH = 60;
    final public const HEIGHT = 60;
    final public const MIME = 'image/png';
    final public const TYPE = TimeLineImagesService::TYPE_LOGO;

    public static function getCode(): string;
    public static function getFilePath(): string;
}