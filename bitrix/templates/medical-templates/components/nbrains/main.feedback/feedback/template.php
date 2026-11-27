<?
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();
// S4_COMPOSITE_FRAME: allow autocomposite (frameMode only)
$this->setFrameMode(true);
/**
 * Bitrix vars
 *
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponentTemplate $this
 * @global CMain $APPLICATION
 * @global CUser $USER
 */
?>
<div class="mfeedback">


<?if(!empty($arResult["ERROR_MESSAGE"]))
{
	foreach($arResult["ERROR_MESSAGE"] as $v)
		ShowError($v);
}

if(strlen($arResult["OK_MESSAGE"]) > 0):?>

	<div class="mf-ok-text"><?=$arResult["OK_MESSAGE"]?></div>

<? else: ?>

	<form action="<?=POST_FORM_ACTION_URI?>" method="POST" enctype="multipart/form-data">

<?=bitrix_sessid_post()?>




	<? foreach($arResult['USER_FIELD'] as $field):?>

		<?if($field['PROPERTY_TYPE'] == "S" and !$field["USER_TYPE"]):?>
		<div class="mf-name">
			<div class="mf-text">
				<?=$field['NAME']?>

				<?if($field['IS_REQUIRED'] == "Y"):?>
					<span class="mf-req">*</span>
				<?endif?>
			</div>
			<input type="text" name="<?=$field['CODE']?>" value="<?=$arResult[$field['CODE']]?>">
		</div>
		<? else: ?>
		<div class="mf-name">
			<div class="mf-text">
				<?=$field['NAME']?>

				<?if($field['IS_REQUIRED'] == "Y"):?>
					<span class="mf-req">*</span>
				<?endif?>
			</div>
			<textarea name="<?=$field['CODE']?>" rows="10"><?=$arResult[$field['CODE']]?></textarea>
		</div>
		<? endif; ?>

	<? endforeach; ?>

	<div class="mf-name" id="feedback-consent-wrap">
		<label>
			<input type="checkbox" id="feedback-consent" name="feedback-consent">
			<span>Нажимая на эту кнопку, я даю своё <a target="_blank" href="/upload/legal/legal-consent.png">согласие на обработку персональных данных</a> и соглашаюсь с условиями <a target="_blank" href="/upload/legal/legal-personal-data.png">политики обработки персональных данных</a>.</span>
		</label>
		<div class="mf-consent-error" style="display:none;color:#a94442;margin-top:8px;">
			Необходимо дать согласие на обработку персональных данных
		</div>
	</div>

	<input type="hidden" name="PARAMS_HASH" value="<?=$arResult["PARAMS_HASH"]?>">
	<input type="submit" name="submit" class="subscribe__btn" value="<?=GetMessage("MFT_SUBMIT")?>">
</form>

<? endif; ?>

</div>
