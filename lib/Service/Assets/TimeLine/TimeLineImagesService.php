<?php

namespace Base\Module\Service\Assets\TimeLine;

interface TimeLineImagesService
{
    public const SERVICE_CODE = 'base.module.assets.timeline.images.service';
    public const TYPE_ICON = 'icon';
    public const TYPE_LOGO = 'logo';

    public function setTimelineImages(array $timeLineImages): self;
    public function install(): void;
    public function unInstall(bool $saveData): void;
    public function reInstall(): void;
}