<?php
/**
 * @global CMain $APPLICATION
 */

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Context;
use Bitrix\Main\Application;
use Example\Api\Options;

define('ADMIN_MODULE_NAME', 'example.api');

Loc::loadMessages(__FILE__);

if (!Loader::includeModule(ADMIN_MODULE_NAME))
{
    return;
}

$MODULE_ID = 'example.api';

$tabControl = Options::getTabControl();
$tabParams = Options::getTabParams();

$post = Context::getCurrent()->getRequest()->getPostList();
$file = Context::getCurrent()->getRequest()->getFileList();

if (!empty($REQUEST_METHOD) && $REQUEST_METHOD === 'POST' && check_bitrix_sessid() && $post['save'])
{
    foreach ($tabParams as $tabName => $tabValues)
    {
        foreach($tabValues as $option)
        {
            if ($option['type'] == 'file')
            {
                $arFile = $file[$option['code']];
                $arFile["old_file"] = (int)Option::get(ADMIN_MODULE_NAME, $option['code']);
                $arFile["del"] = $post[$option['code'] . "_del"];
                $arFile["MODULE_ID"] = ADMIN_MODULE_NAME;
                $fId = CFile::SaveFile($arFile, ADMIN_MODULE_NAME);
                if($fId>0){
                    Option::set(ADMIN_MODULE_NAME, $option['code'], $fId);
                }
            }
            elseif ($option['type'] == 'checkbox')
            {
                Option::set(ADMIN_MODULE_NAME, $option['code'], isset($post[$option['code']]) && $post[$option['code']] === 'Y' ? 'Y' : 'N');
            }
            elseif ($post[$option['code']])
            {
                if ($option['type'] == 'multiline')
                {
                    $values = [];
                    foreach ($post[$option['code']] as $key => $val)
                    {
                        $val = str_replace(' ', '', $val);
                        if (!empty($val))
                            $values[] = $val;
                    }
                    $values = array_unique($values);
                    Option::set(ADMIN_MODULE_NAME, $option['code'], serialize($values));
                }
                else
                {
                    Option::set(ADMIN_MODULE_NAME, $option['code'], trim($post[$option['code']]));
                }
            }
        }
    }

    Application::getInstance()->getTaggedCache()->clearByTag(ADMIN_MODULE_NAME);

    if ($ex = $APPLICATION->GetException())
    {
        $message = new CAdminMessage('Произошла ошибка при сохранении настроек', $ex);
    }
    else
    {
        LocalRedirect($APPLICATION->GetCurPage() . '?mid=' . ADMIN_MODULE_NAME . '&lang=' . LANGUAGE_ID . '&' . $tabControl->ActiveTabParam());
    }

    echo $message->Show();
}

$tabControl->Begin();
?>
    <style>
        .multiline-input button{
            width:150px;
        }
        .btn-line td{
            padding:10px 0;
        }
        .template-line{
            display:none;
        }
    </style>
    <script type="text/javascript">
        function removeRow(obj) {
            let parentTr = obj.closest('tr');
            parentTr.remove();
        }
        function addRow(obj) {
            let template = obj.closest('.multiline-input').querySelector('.template-line').cloneNode(true);
            let btnLine = obj.closest('.btn-line');
            template.classList.remove('template-line');
            btnLine.before(template);
        }
    </script>

    <form method="post" action="<?= $APPLICATION->GetCurPage() ?>?lang=<?= urlencode(LANG) ?>&mid=<?= urlencode($mid) ?>">
        <?= bitrix_sessid_post() ?>
        <?foreach ($tabParams as $tabName => $tabValues):?>
            <? $tabControl->BeginNextTab() ?>
            <?foreach ($tabValues as $option):?>
                <?
                $optionValue =  Option::get(ADMIN_MODULE_NAME, $option['code'], $option['def_value']);
                ?>
                <tr>
                    <td>
                        <label for="<?=$option['code']?>"><?=$option['title']?>:</label>
                    </td>
                    <td>
                        <?if ($option['type'] == 'textarea'):?>
                            <?$APPLICATION->IncludeComponent("bitrix:fileman.light_editor","", Array(
                                    "CONTENT" => $optionValue,
                                    "INPUT_NAME" => $option['code'],
                                    "INPUT_ID" => $option['code'],
                                    "WIDTH" => "70%",
                                    "HEIGHT" => "200px",
                                    "RESIZABLE" => "N",
                                    "AUTO_RESIZE" => "Y",
                                    "VIDEO_ALLOW_VIDEO" => "N",
                                    "VIDEO_MAX_WIDTH" => "640",
                                    "VIDEO_MAX_HEIGHT" => "480",
                                    "VIDEO_BUFFER" => "20",
                                    "VIDEO_LOGO" => "",
                                    "VIDEO_WMODE" => "transparent",
                                    "VIDEO_WINDOWLESS" => "Y",
                                    "VIDEO_SKIN" => "/bitrix/components/bitrix/player/mediaplayer/skins/bitrix.swf",
                                    "USE_FILE_DIALOGS" => "Y",
                                    "ID" => "",
                                    "JS_OBJ_NAME" => ""
                                )
                            );?>
                        <?elseif($option['type'] == 'simple-textarea'):?>
                            <textarea name="<?=$option['code']?>"><?=$optionValue?></textarea>
                        <?elseif($option['type'] == 'radio'):?>
                            <?foreach ($option['values'] as $param => $title):?>
                                <label>
                                    <?=$title?> <input type="radio" name="<?=$option['code']?>" <?=$optionValue == $param ? 'checked' : ''?> value="<?=$param?>">
                                </label>
                            <?endforeach?>
                        <?elseif($option['type'] == 'checkbox'):?>
                            <label>
                                <input type="checkbox" name="<?=$option['code']?>" <?= $optionValue === 'Y' ? 'checked' : ''?> value="Y">
                            </label>
                        <?elseif($option['type'] == 'select'):?>
                            <select name="<?=$option['code']?>">
                                <?foreach ($option['values'] as $param => $title):?>
                                    <option value="<?=$param?>" <?=$optionValue == $param ? 'selected' : ''?>><?=$title?></option>
                                <?endforeach?>
                            </select>
                        <?elseif($option['type'] == 'number'):?>
                            <input type="number" autocomplete="off" name="<?=$option['code']?>" value="<?=$optionValue?>" />
                        <?elseif($option['type'] == 'multiline'):?>
                            <?$optionValue = unserialize($optionValue)?>
                            <table class="multiline-input">
                                <tr class="input-line template-line">
                                    <td>
                                        <input type="text" name="<?=$option['code']?>[]" value="" />
                                    </td>
                                    <td>
                                        <button type="button" class="adm-btn" onclick="removeRow(this);">Удалить</button>
                                    </td>
                                </tr>
                                <?foreach ($optionValue as $value):?>
                                    <tr class="input-line">
                                        <td>
                                            <input type="text" name="<?=$option['code']?>[]" value="<?=$value?>" />
                                        </td>
                                        <td>
                                            <button type="button" class="adm-btn" onclick="removeRow(this);">Удалить</button>
                                        </td>
                                    </tr>
                                <?endforeach;?>
                                <tr class="btn-line">
                                    <td>
                                        <button type="button" class="adm-btn" onclick="addRow(this);">Добавить</button>
                                    </td>
                                </tr>
                            </table>
                        <?elseif($option['type'] == 'file'):
                            echo CFile::InputFile(
                                $option['code'],
                                0,
                                $optionValue,
                                false,
                                0,
                                false,
                                "class=typefile",
                                0,
                                "class=typeinput",
                                "",
                                true,
                                true
                            );?>
                        <?else:?>
                            <input type="text" autocomplete="off" name="<?=$option['code']?>" value="<?=$optionValue?>" />
                        <?endif?>
                    </td>
                </tr>
            <?endforeach?>
        <?endforeach;?>

        <? $tabControl->Buttons() ?>

        <input type="submit" name="save" value="<?= Loc::getMessage('MAIN_SAVE') ?>" title="<?= Loc::getMessage('MAIN_OPT_SAVE_TITLE') ?>" class="adm-btn-save">
    </form>
<? $tabControl->End() ?>