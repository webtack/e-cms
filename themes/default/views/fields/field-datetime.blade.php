{{--
    Field of the type `datetime`. Candidates, most specific first: {t}/field-datetime--{key}, {t}/field-datetime, {t}/field--{key}, {t}/field,
    fields/field-datetime--{key}, fields/field-datetime, fields/field--{key}, fields/field ({t} is the record type key).

    Variables (only these: the shared $site, $meta, ... are NOT available in a field template):

    $items      array                     ALWAYS an array of ready values from FieldType::present(), also for a single field (then one element).
                                          It is never empty: a field without values prints nothing and this template is not even looked up.
    $field      Webtack\Ecms\Models\ContentField  the field (name is its label, printed in field__label unless hide_label is on; key, type, settings, ...)
    $key        string                    key of the field
    $ftype      string                    type of the field
    $multiple   bool                      whether the field is multiple
    $node       Webtack\Ecms\Models\ContentNode   the record the field belongs to
    $type       Webtack\Ecms\Models\ContentType   its type

    Each element of $items: Carbon\CarbonImmutable, the time as typed. It is not converted; `SiteTime::wall()` only gives
    the machine-readable attribute the offset of the site time zone.
--}}
<div class="field field-datetime field--{{ $key }} mt-4">
    @unless ($field->hide_label)
        <div class="field__label text-sm font-medium text-muted">{{ $field->name }}</div>
    @endunless
    @foreach ($items as $item)
        <div class="field__item mt-1 text-ink"><time datetime="{{ \Webtack\Ecms\Support\SiteTime::wall($item)->toIso8601String() }}">{{ $item->format('Y-m-d H:i') }}</time></div>
    @endforeach
</div>
