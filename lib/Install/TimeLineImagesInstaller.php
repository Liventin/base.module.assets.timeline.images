<?php

namespace Base\Module\Install;

use Base\Module\Exception\ModuleException;
use Base\Module\Install\Interface\Install;
use Base\Module\Install\Interface\ReInstall;
use Base\Module\Service\Assets\TimeLine\TimeLineIcon;
use Base\Module\Service\Assets\TimeLine\TimeLineImagesService as ITimeLineImagesService;
use Base\Module\Service\Assets\TimeLine\TimeLineLogo;
use Base\Module\Service\Container;
use Base\Module\Service\Tool\ClassList;

class TimeLineImagesInstaller implements Install, ReInstall
{
    /**
     * @return array
     * @throws ModuleException
     */
    private function getTimeLineClasses(): array
    {
        /** @var ClassList $classList */
        $classList = Container::get(ClassList::SERVICE_CODE);
        
        return $classList
            ->setSubClassesFilter([TimeLineIcon::class, TimeLineLogo::class])
            ->getFromLib('Assets');
    }

    /**
     * @return void
     * @throws ModuleException
     */
    public function install(): void
    {
        /** @var ITimeLineImagesService $timeLineImagesService */
        $timeLineImagesService = Container::get(ITimeLineImagesService::SERVICE_CODE);
        $timeLineImagesService->setTimelineImages($this->getTimeLineClasses())->install();
    }

    /**
     * @return void
     * @throws ModuleException
     */
    public function reInstall(): void
    {
        /** @var ITimeLineImagesService $timeLineImagesService */
        $timeLineImagesService = Container::get(ITimeLineImagesService::SERVICE_CODE);
        $timeLineImagesService->setTimelineImages($this->getTimeLineClasses())->reInstall();
    }

    public function getInstallSort(): int
    {
        return 2000;
    }

    public function getReInstallSort(): int
    {
        return 2000;
    }
}
