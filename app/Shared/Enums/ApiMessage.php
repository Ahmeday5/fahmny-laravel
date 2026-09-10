<?php

declare(strict_types=1);

namespace App\Shared\Enums;

/**
 * Standard, reusable API response messages.
 *
 * These are generic defaults every module can fall back on so endpoints
 * don't each invent their own wording for the same outcome. A module is
 * always free to pass its own message string instead — this enum exists
 * to remove the need to, not to forbid it.
 */
enum ApiMessage: string
{
    case Success = 'تم تنفيذ الطلب بنجاح';
    case Created = 'تمت الإضافة بنجاح';
    case Updated = 'تم التحديث بنجاح';
    case Deleted = 'تم الحذف بنجاح';
    case NotFound = 'العنصر المطلوب غير موجود';
    case Unauthorized = 'يجب تسجيل الدخول أولاً للقيام بهذا الإجراء';
    case Forbidden = 'ليس لديك صلاحية للقيام بهذا الإجراء';
    case ValidationFailed = 'يوجد خطأ في البيانات المدخلة، يرجى مراجعتها';
    case TooManyRequests = 'محاولات كثيرة جدًا، يرجى المحاولة مرة أخرى بعد قليل';
    case ServerError = 'حدث خطأ غير متوقع، يرجى المحاولة مرة أخرى لاحقًا';
}
