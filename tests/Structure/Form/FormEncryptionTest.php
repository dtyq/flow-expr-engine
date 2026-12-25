<?php

declare(strict_types=1);
/**
 * Copyright (c) The Magic , Distributed under the software license
 */

namespace Dtyq\FlowExprEngine\Test\Structure\Form;

use Dtyq\FlowExprEngine\Builder\FormBuilder;
use Dtyq\FlowExprEngine\Exception\FlowExprEngineException;
use Dtyq\FlowExprEngine\Kernel\Utils\AesUtil;
use Dtyq\FlowExprEngine\Structure\Expression\DataType;
use Dtyq\FlowExprEngine\Structure\Expression\Expression;
use Dtyq\FlowExprEngine\Structure\Expression\ExpressionItem;
use Dtyq\FlowExprEngine\Structure\Expression\ExpressionType;
use Dtyq\FlowExprEngine\Structure\Expression\Value;
use Dtyq\FlowExprEngine\Structure\Expression\ValueType;
use Dtyq\FlowExprEngine\Structure\Form\Form;
use Dtyq\FlowExprEngine\Test\BaseTestCase;
use Throwable;

/**
 * @internal
 * @coversNothing
 */
class FormEncryptionTest extends BaseTestCase
{
    /**
     * 修复前的代码对 "hello {node.name}" 加密得到的内容.
     */
    private const EXISTING_ENCRYPTED_VALUE = 'HBRH2erQCqF1OyrDS7hVlHR+StdhIyyjCXJdvT5T70fEUoa/gdYVIuZSI1tACXUJ4ljmB2rkPWO0uVzkOQEyVkSuE/jvrWsX6VkhFKz1TWbt3DQI61KCSM8Z/Pq28tyrlpEimNrRuw6UkCu1d70JTO7zB6EXHd1PL1PuIEC36scOqjcZQw0s6pSGsfoP5NpgGx7ihMJ+1h4SuCi5tv7xDJpiVjzUPGe7dAmKNzpNoFuKoMZCQRj2Sj2gcO+896MCnH+NNSq3F5R0F481KYm6U5ohKb4opSIzCSzeMkh4M/IbHuKEwn7WHhK4KLm2/vEMS7rtFFfB6Z5FgA9AgxS791/W9bGi8I29r6bhXJ8vmV5/YOPwnQlJ13s2t2gj1ZP3dnfzfoL8/aoi4UzlWjqJtAOAnT/VVcnm5g3fUiuDwfQ2dngmff5zLxBoj3wSK7NVp6Eyo8MPblIAxIp8O89ZYL3EWwfCIvQ7AuIeMZw0dALnNa7Tx5elu1bs/Bzy6VZt8rNCn+zlc1p/1+t6dKUlqXR+StdhIyyjCXJdvT5T70dElzJk3CsPa2zO+N1XEWoCBvOHAbRRn1mrgdT9+8cl72DC8yNU/KPRp0monhUMWloNfoIaag/BY8PHMbZJFsdIhFJLIsOJeWJdTlazRv0Z5rbfZXIDbYY8CwjqGkJQmTSlQoVAFXHQx/I+ZcHGXniTaf59AIEn45k0bm2lVqJWFQuHtZCpJJRdguclQ/sSvibNF3eKzB2LTYpUTS7/m+8sAyJydBzzFjLRSs0jE6wp1oFOjflqth0VU0m/UGeQxseE7FkNhONSR37dg00OHnY1C4e1kKkklF2C5yVD+xK+Js0Xd4rMHYtNilRNLv+b7ywDInJ0HPMWMtFKzSMTrCnW2TTusVvNjAy7ojhRgJvTEcPz8H/BKFkd2Y6xGFjZupyM6BjxOmcJKnK8RvAG+WCzGgQZaLZ2wFU81oglFLNPfPlmGC0pNyZzsZrjQunfb1JHKj6Z62sw3YcguBnXVC0IqW4bpZ4pPDiG+Y98qon/LQ/1pYVcjDU5kOufPCJbV/yoRnxqAN4wM5JXUyrfjX7+9IKxsdW1uG6ieTm6+2Pz2VEQXxr1RxDt4QM0s05f1s0rJAgVFo6xmqexaQZO+qP3R3X49PqDKSXAkmnIZovmNm2SGP7fzc/2vcwH8+z0+jZgoMrMA1Tj2CEG05oejPJLIpPW+E2j21gzmYYd/5O5msY8REF7SttFJ/yUnc2kA69Hdfj0+oMpJcCSachmi+Y2bZIY/t/Nz/a9zAfz7PT6NvdF7lzvGB1zp3JyAIlAQ0OqNKgg9qE3WsDipxzfbzWIB7mE1yxt+r5Gc5jQjoETdqxHZOJWzJxEqk6wJtg7wU+cp+UAAgpoRYbJ0d1r4Amgz6OLuazbhkZjorAcqvDeLbbQWSFfntg1ip0RgW+odAU6WNT/8XiBis13CNHpqMAqsyS133yIsZu6LQrDo6SXw0doC7Kug8hKpuolEj957E/a7xt/Wn5w0/meMlO6QafbW1bZXdC9YSoj+5FDv6vX94jDN1x6JgONR8iF9qO3HtuzJLXffIixm7otCsOjpJfDR2gLsq6DyEqm6iUSP3nsT2uXV0ODdvNMFFEDG9YgWHWGpAwIjwdLVcSPLfUuGa8FblEMbmbT7zeWQrvTm9U8/7yeDMreT91n0uQZFtZSpvPJmsP+vzfMA8sT4SsCf4RJdH5K12EjLKMJcl29PlPvR8RShr+B1hUi5lIjW0AJdQlzStppnCEA5Ce7WaPdK3aAkLIV6pwhQFGxl/5WAlWmvg1+ghpqD8Fjw8cxtkkWx0jpKIMgwiozktz3TX4wDtWe1zYp4LaLJNR1MIDeos4pi5MN3cbFvpuoIb9NSG+/j5U=';

    public function testEncryption()
    {
        $builder = new FormBuilder();

        $form = $builder->build(json_decode(
            <<<'JSON'
{
    "type": "object",
    "key": "root",
    "sort": 0,
    "title": "root节点",
    "description": "desc",
    "items": null,
    "value": null,
    "encryption": false,
    "encryption_value": null,
    "required": [
        "string_key"
    ],
    "properties": {
        "string_key": {
            "type": "string",
            "key": "string_key",
            "sort": 0,
            "title": "数据类型为string",
            "description": "desc",
            "items": null,
            "properties": null,
            "required": null,
            "encryption": true,
            "encryption_value": null,
            "value": {
                "type": "const",
                "const_value": [
                    {
                        "type": "input",
                        "value": "string_key_value",
                        "name": "name",
                        "args": null
                    }
                ],
                "expression_value": null
            }
        }
    }
}
JSON,
            true
        ));

        $this->assertInstanceOf(Form::class, $form);
        $this->assertEquals([
            'string_key' => 'string_key_value',
        ], $form->getKeyValue());

        $form1 = $builder->build($form->toArray());
        $this->assertEquals([
            'string_key' => 'string_key_value',
        ], $form1->getKeyValue());
    }

    public function testUpdate()
    {
        $builder = new FormBuilder();
        $form = $builder->build(json_decode(
            <<<'JSON'
{
    "type": "object",
    "key": "root",
    "sort": 0,
    "title": "root节点",
    "description": "desc",
    "items": null,
    "value": null,
    "encryption": false,
    "encryption_value": null,
    "required": [
        "string_key"
    ],
    "properties": {
        "string_key": {
            "type": "string",
            "key": "string_key",
            "sort": 0,
            "title": "数据类型为string",
            "description": "desc",
            "items": null,
            "properties": null,
            "required": null,
            "encryption": true,
            "encryption_value": "lFvgK7FQXqw0h6DWOfm1O7TDwzicApuiZiKqNeLvFAbEUoa\/gdYVIuZSI1tACXUJ4ljmB2rkPWO0uVzkOQEyVkSuE\/jvrWsX6VkhFKz1TWZx5A6qc\/BgaGKvn4QeLWFZM8Gf43+QYROpbubCp69mke7zB6EXHd1PL1PuIEC36sdIl2rGECsW6zjxRTz5\/g96cikap5\/1y5WiefSzCXIjDS2bgwpbLl9LTQ7YQ+OBJoiKoMZCQRj2Sj2gcO+896MCnH+NNSq3F5R0F481KYm6UxR+4ab1uH8cWD3gPi0RnWpyKRqnn\/XLlaJ59LMJciMNql8rzbY7DZKimPv3pHrL8F\/W9bGi8I29r6bhXJ8vmV5\/YOPwnQlJ13s2t2gj1ZP3dnfzfoL8\/aoi4UzlWjqJtDUcKSuAsXX6M1tKlPWggpL2VdNPS5lO9uGeGQPK4F4Lp6Eyo8MPblIAxIp8O89ZYL3EWwfCIvQ7AuIeMZw0dALnNa7Tx5elu1bs\/Bzy6VZtjy4vRFkI2VVcroS34ZkGarTDwzicApuiZiKqNeLvFAZElzJk3CsPa2zO+N1XEWoCBvOHAbRRn1mrgdT9+8cl71ppV3lBW1naoiHWakRMUS1CjxCcDWnM6SmbvgJ1fld3hFJLIsOJeWJdTlazRv0Z5rbfZXIDbYY8CwjqGkJQmTSlQoVAFXHQx\/I+ZcHGXniT9A9CX20B1XHt+VbvzpxGRRbVHceAPw0AU6HFMs6gXLhadJw+whKtFGHD3zaxMafsAyJydBzzFjLRSs0jE6wp1oFOjflqth0VU0m\/UGeQxsd5f2pOBJS97JsvrEEJjF1yFtUdx4A\/DQBTocUyzqBcuFp0nD7CEq0UYcPfNrExp+wDInJ0HPMWMtFKzSMTrCnW2TTusVvNjAy7ojhRgJvTEbq+1kd1hdjIGrGzRMP9SzS8TU+66nSUxmfizVyri1HND+GPXuoCReAgvubahRUBrWugwRrGZ7IZnbc2DvNCv13ntLZWAbO7AaC5cSv1ktzmaLJxYAMy21s8mgDIuv1FweqBsLuBLkBJUxuMvYnl01+0w8M4nAKbomYiqjXi7xQGDjCVim8cOwvm\/T4A0CJWPn9bAkM982hXK6jte+M\/LHR21w1TmAcc1jsiUhv2VI1nfSahfG3RPPdCfSfmtHGdZrTDwzicApuiZiKqNeLvFAYOMJWKbxw7C+b9PgDQIlY++JPxQ2DGhhbOogWMBV+hZYs+xawHHnECi+7T3F4i8KMUfh+fo7WFD\/dgqSWF1+62YmyXNDxd+5HQdlDj39q9Qa6LetW1Vix6h3K0P5zqw94zwZ\/jf5BhE6lu5sKnr2aR8NTnYicx2Z\/wGwCUXJFraEYua1oT2dcsHFic3zFbPmBlv9otsME4rFjffI3PDFD79lXTT0uZTvbhnhkDyuBeC5QphJqN2+imv+fK6pVZi3rJJKVQUtNZxoF7DYY+vefM",
            "value": {
                "type": "const",
                "const_value": [
                    {
                        "type": "input",
                        "value": "string_key_value111",
                        "name": "name",
                        "args": null
                    }
                ],
                "expression_value": null
            }
        }
    }
}
JSON,
            true
        ));

        $this->assertInstanceOf(Form::class, $form);
        $this->assertEquals([
            'string_key' => 'string_key_value111',
        ], $form->getKeyValue());
    }

    /**
     * 修复前写入的密文（由修复前的代码生成）仍能读取，且结果与未加密时一致.
     */
    public function testReadExistingEncryptedValue(): void
    {
        $form = $this->buildEncryptedForm(self::EXISTING_ENCRYPTED_VALUE);

        $this->assertSame(['string_key' => 'hello world'], $form->getKeyValue(['node' => ['name' => 'world']]));
        $this->assertSame('node.name', $form->getAllFieldsExpressionItem()[0]->getValue());
    }

    /**
     * 带函数参数、展示值的表达式加密后，还原结果与加密前完全一致.
     *
     * @dataProvider encryptedValues
     */
    public function testEncryptedValueKeepsStructure(array $value): void
    {
        $form = $this->buildEncryptedForm(null, $value);
        $restored = $this->buildEncryptedForm($form->toArray()['properties']['string_key']['encryption_value']);

        $expected = Value::build($value);
        $expected->setDataType(DataType::String);
        $this->assertEquals($expected, $restored->getProperties()['string_key']->getExecuteValue());
    }

    public static function encryptedValues(): array
    {
        return [
            'nested method args' => [[
                'type' => 'expression',
                'const_value' => null,
                'expression_value' => [[
                    'type' => 'methods',
                    'value' => 'md5',
                    'name' => 'md5',
                    'args' => [[
                        'type' => 'expression',
                        'const_value' => null,
                        'expression_value' => [[
                            'type' => 'fields',
                            'value' => 'node.name',
                            'name' => 'name',
                            'args' => null,
                            'trans' => 'toString()',
                        ]],
                    ]],
                ]],
            ]],
            'display value' => [[
                'type' => 'const',
                'const_value' => [[
                    'type' => 'names',
                    'value' => '',
                    'name' => 'names',
                    'args' => null,
                    'names_value' => [
                        ['id' => '1', 'name' => 'a'],
                        ['id' => '2', 'name' => 'b'],
                    ],
                ]],
                'expression_value' => null,
            ]],
        ];
    }

    /**
     * 请求自带的密文只要含有不允许的对象就被拒绝，且不会创建该对象.
     *
     * @dataProvider unsafePayloads
     */
    public function testRejectUnsafeEncryptedValue(string $payload): void
    {
        UnserializeProbe::$wakeups = 0;
        $form = $this->buildEncryptedForm($this->encryptPayload($payload));

        $error = null;
        try {
            $form->getKeyValue();
        } catch (Throwable $throwable) {
            $error = $throwable;
        }

        $this->assertSame(0, UnserializeProbe::$wakeups);
        $this->assertInstanceOf(FlowExprEngineException::class, $error);
        $this->assertSame('Encrypted value is invalid', $error->getMessage());
    }

    public static function unsafePayloads(): array
    {
        $wrap = static fn (mixed $value): string => serialize(new Value(
            ValueType::Const,
            new Expression([new ExpressionItem(ExpressionType::Input, $value, 'name')])
        ));

        return [
            'top level object' => [serialize(new UnserializeProbe())],
            'object in array' => [serialize([new UnserializeProbe()])],
            'object in mixed property' => [$wrap(new UnserializeProbe())],
            'object in nested array' => [$wrap(['a' => ['b' => new UnserializeProbe()]])],
            'enum outside allowed list' => [$wrap(UnserializeProbeEnum::Probe)],
        ];
    }

    /**
     * 循环引用在求值前被拒绝，避免递归耗尽内存.
     */
    public function testRejectCircularEncryptedValue(): void
    {
        $array = [];
        $array['self'] = &$array;
        $item = new ExpressionItem(ExpressionType::Input, $array, 'name');
        $arrayPayload = serialize(new Value(ValueType::Const, new Expression([$item])));

        $item = new ExpressionItem(ExpressionType::Input, '', 'name');
        $value = new Value(ValueType::Const, new Expression([$item]));
        $item->setDisplayValue($value);

        foreach ([$arrayPayload, serialize($value)] as $payload) {
            try {
                $this->buildEncryptedForm($this->encryptPayload($payload))->getKeyValue();
                $this->fail('Circular value must be rejected');
            } catch (FlowExprEngineException $exception) {
                $this->assertSame('Encrypted value is invalid', $exception->getMessage());
            }
        }
    }

    /**
     * 大量自引用元素要在展开前被拒绝，检查本身不能成倍占用内存.
     */
    public function testRejectSelfReferencesWithoutMemoryAmplification(): void
    {
        $count = 1000;
        $payload = "a:{$count}:{";
        for ($i = 0; $i < $count; ++$i) {
            $payload .= "i:{$i};R:1;";
        }
        $form = $this->buildEncryptedForm($this->encryptPayload($payload . '}'));

        $before = memory_get_peak_usage();
        try {
            $form->getKeyValue();
            $this->fail('Self references must be rejected');
        } catch (FlowExprEngineException $exception) {
            $this->assertSame('Encrypted value is invalid', $exception->getMessage());
        }
        $this->assertLessThan(8 * 1024 * 1024, memory_get_peak_usage() - $before);
    }

    /**
     * 内容不是 Value 时仍按没有加密值处理.
     */
    public function testNonValuePayloadIsIgnored(): void
    {
        foreach (['', 'N;', 'b:0;', serialize('text'), serialize(['a' => 1])] as $payload) {
            $form = $this->buildEncryptedForm($this->encryptPayload($payload));
            $this->assertSame(['string_key' => null], $form->getKeyValue());
        }
    }

    /**
     * 构造只有一个加密字段的表单.
     */
    private function buildEncryptedForm(?string $encryptionValue, ?array $value = null): Form
    {
        $form = (new FormBuilder())->build([
            'type' => 'object',
            'key' => 'root',
            'properties' => [
                'string_key' => [
                    'type' => 'string',
                    'encryption' => true,
                    'encryption_value' => $encryptionValue,
                    'value' => $value,
                ],
            ],
        ]);
        $this->assertInstanceOf(Form::class, $form);

        return $form;
    }

    /**
     * 使用测试密钥加密指定内容.
     */
    private function encryptPayload(string $payload): string
    {
        return AesUtil::encode('1234567890123456_string_key', $payload);
    }
}

/**
 * 反序列化探针，只记录是否被创建.
 */
class UnserializeProbe
{
    public static int $wakeups = 0;

    public function __wakeup(): void
    {
        ++self::$wakeups;
    }
}

enum UnserializeProbeEnum
{
    case Probe;
}
