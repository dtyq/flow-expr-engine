<?php

declare(strict_types=1);
/**
 * Copyright (c) The Magic , Distributed under the software license
 */

namespace Dtyq\FlowExprEngine\Structure\Form;

use Dtyq\FlowExprEngine\Exception\FlowExprEngineException;
use Dtyq\FlowExprEngine\Structure\Expression\DataType;
use Dtyq\FlowExprEngine\Structure\Expression\Expression;
use Dtyq\FlowExprEngine\Structure\Expression\ExpressionItem;
use Dtyq\FlowExprEngine\Structure\Expression\ExpressionType;
use Dtyq\FlowExprEngine\Structure\Expression\Value;
use Dtyq\FlowExprEngine\Structure\Expression\ValueType;
use Dtyq\FlowExprEngine\Structure\StructureType;
use UnitEnum;

/**
 * 还原表单加密字段的值.
 *
 * 加密内容可以由请求直接传入，解密成功不代表内容可信，只允许还原表达式值自身用到的类型.
 */
final class EncryptedValueUnserializer
{
    /**
     * Value 序列化后会出现的全部类型，给 Value 及其成员增加新的对象类型时需要同步补充.
     */
    private const ALLOWED_CLASSES = [
        Value::class,
        Expression::class,
        ExpressionItem::class,
        StructureType::class,
        ValueType::class,
        ExpressionType::class,
        DataType::class,
    ];

    /**
     * 还原加密前的值，内容不是 Value 时返回 null，含有不允许的对象时抛出异常.
     */
    public static function unserialize(string $payload): ?Value
    {
        $value = unserialize($payload, ['allowed_classes' => self::ALLOWED_CLASSES]);
        self::assertSafe($value, strlen($payload));

        return $value instanceof Value ? $value : null;
    }

    /**
     * 检查还原结果中的每个对象.
     *
     * allowed_classes 不会报错，只把不允许的类换成 __PHP_Incomplete_Class。它可以留在 mixed 属性里，
     * 之后再次序列化时会恢复成原来的类名，因此必须整体拒绝；枚举不受 allowed_classes 限制，也在这里检查.
     *
     * @param int $maxNodes 子节点总数上限。每个子节点至少占用一个字节，超过内容长度说明存在循环或重复引用
     */
    private static function assertSafe(mixed $value, int $maxNodes): void
    {
        $pending = [$value];
        $visited = [];
        $count = 0;
        while ($pending) {
            $node = array_pop($pending);
            if (is_object($node)) {
                // 正常的值是树形结构，除枚举外同一个对象不会出现两次
                if (! in_array($node::class, self::ALLOWED_CLASSES, true) || isset($visited[spl_object_id($node)])) {
                    throw new FlowExprEngineException('Encrypted value is invalid');
                }
                if ($node instanceof UnitEnum) {
                    continue;
                }
                $visited[spl_object_id($node)] = true;
                $node = (array) $node;
            }
            if (is_array($node)) {
                // 必须在展开前判断，否则少量自引用元素就能让待检查列表成倍增长、耗尽内存
                $count += count($node);
                if ($count > $maxNodes) {
                    throw new FlowExprEngineException('Encrypted value is invalid');
                }
                foreach ($node as $child) {
                    $pending[] = $child;
                }
            }
        }
    }
}
