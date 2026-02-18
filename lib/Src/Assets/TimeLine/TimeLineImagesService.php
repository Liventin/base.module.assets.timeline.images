<?php

namespace Base\Module\Src\Assets\TimeLine;

use Base\Module\Exception\ModuleException;
use Base\Module\Service\Assets\TimeLine\TimeLineIcon;
use Base\Module\Service\Assets\TimeLine\TimeLineImagesService as ITimeLineImagesService;
use Base\Module\Service\Assets\TimeLine\TimeLineLogo;
use Base\Module\Service\LazyService;
use Bitrix\Crm\Service\Timeline\Layout\Common\Icon;
use Bitrix\Crm\Service\Timeline\Layout\Common\Logo;
use Bitrix\Crm\Timeline\Entity\CustomIconTable;
use Bitrix\Crm\Timeline\Entity\CustomLogoTable;
use Bitrix\Main\File\Image as bxImage;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use CFile;
use Exception;

#[LazyService(serviceCode: ITimeLineImagesService::SERVICE_CODE, constructorParams: [])]
class TimeLineImagesService implements ITimeLineImagesService
{
    private array $timeLineImages = [];

    /**
     * @throws LoaderException
     */
    public function __construct()
    {
        Loader::requireModule('crm');
    }

    public function setTimelineImages(array $timeLineImages): self
    {
        $this->timeLineImages = $timeLineImages;
        return $this;
    }

    /**
     * @return void
     * @throws ModuleException
     */
    public function install(): void
    {
        if (empty($this->timeLineImages)) {
            return;
        }

        /** @var TimeLineLogo|TimeLineIcon $image */
        foreach ($this->timeLineImages as $image) {
            if ($image::TYPE === self::TYPE_ICON) {
                $this->addIcon($image);
            } elseif ($image::TYPE === self::TYPE_LOGO) {
                $this->addLogo($image);
            }
        }
    }

    public function unInstall(bool $saveData): void
    {
    }

    /**
     * @return void
     * @throws ModuleException
     */
    public function reInstall(): void
    {
        $this->install();
    }

    /**
     * @param TimeLineLogo|TimeLineIcon $image
     * @return bool
     * @noinspection PhpDocSignatureInspection
     * @throws ModuleException
     * @throws Exception
     */
    private function addIcon(string $image): void
    {
        $iconData = Icon::initFromCode($image::getCode())->getData() ?? [];
        if (!empty($iconData)) {
            return;
        }

        $this->checkImageParam($image);
        $fileId = $this->addFileInBx($image);

        $addResult = CustomIconTable::add([
            'CODE' => $image::getCode(),
            'FILE_ID' => $fileId,
        ]);

        if (!$addResult->isSuccess()) {
            throw new ModuleException(
                'Cant register image: ' . implode('; ', $addResult->getErrorMessages())
            );
        }
    }

    /**
     * @param TimeLineLogo|TimeLineIcon $image
     * @return void
     * @noinspection PhpDocSignatureInspection
     * @throws ModuleException
     * @throws Exception
     */
    private function addLogo(string $image): void
    {
        $logo = Logo::getInstance($image::getCode())->createLogo();
        if ($logo !== null) {
            return;
        }

        $this->checkImageParam($image);
        $fileId = $this->addFileInBx($image);

        $addResult = CustomLogoTable::add([
            'CODE' => $image::getCode(),
            'FILE_ID' => $fileId,
        ]);

        if (!$addResult->isSuccess()) {
            throw new ModuleException(
                'Cant register image: ' . implode('; ', $addResult->getErrorMessages())
            );
        }
    }

    /**
     * @param TimeLineLogo|TimeLineIcon $image
     * @return void
     * @noinspection PhpDocSignatureInspection
     * @throws ModuleException
     */
    private function checkImageParam(string $image): void
    {
        $info = (new bxImage($image::getFilePath()))->getInfo();
        if (
            $info === null
            || $info->getWidth() !== $image::WIDTH
            || $info->getHeight() !== $image::HEIGHT
            || $info->getMime() !== $image::MIME
        ) {
            throw new ModuleException(
                'Only mime:' . $image::MIME . ' ' . $image::WIDTH . 'px on ' . $image::HEIGHT . 'px is supported',
            );
        }
    }

    /**
     * @param TimeLineLogo|TimeLineIcon $image
     * @return int
     * @noinspection PhpDocSignatureInspection
     * @throws ModuleException
     */
    private function addFileInBx(string $image): int
    {
        $fileFields = CFile::MakeFileArray($image::getFilePath());
        $fileFields['MODULE_ID'] = 'crm';

        $fileId = (int)CFile::saveFile($fileFields, 'crm');
        if ($fileId <= 0) {
            throw new ModuleException('Cant save file: ' . implode('; ', $fileFields));
        }

        return $fileId;
    }

}