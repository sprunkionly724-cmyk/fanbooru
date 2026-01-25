<?php

declare(strict_types=1);

namespace Shimmie2;

use MicroHTML\HTMLElement;

use function MicroHTML\{INPUT};

class PostLockTheme extends Themelet
{
    public function get_lock_editor_html(Image $image): HTMLElement
    {
        return SHM_POST_INFO(
            "Metadata Locked",
            $image->is_locked() ? "Yes (For Admins Edit your Details)" : "No",
            Ctx::$user->can(PostLockPermission::EDIT_IMAGE_LOCK) ? INPUT(["type" => "checkbox", "name" => "locked", "checked" => $image->is_locked()]) : null
        );
    }
}
