<?php

/**
 * OptelyaCatalogSetting names the fields of the shared event settings (the
 * e-mails and the cancellation page): a field renamed in the JSON, or a case
 * without field, would read nothing.
 */

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaPostType.php';
require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaCatalogSetting.php';

it('names exactly the fields of the event settings', function (): void {
    $json = json_decode((string) file_get_contents(OPTELYA_THEME_DIR . 'acf-json/group_optelya_event_settings.json'), true);
    $cases = array_map(static fn(OptelyaCatalogSetting $setting): string => $setting->value, OptelyaCatalogSetting::cases());

    expect($cases)->toEqualCanonicalizing(array_values(array_filter(array_column($json['fields'], 'name'))));
});

it('keeps no settings page for the solutions nor the industries', function (string $group): void {
    expect(file_exists(OPTELYA_THEME_DIR . "acf-json/group_optelya_{$group}.json"))->toBeFalse();
})->with(['solution_settings', 'industry_settings']);
