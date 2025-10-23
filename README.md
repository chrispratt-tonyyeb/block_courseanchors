# block_courseanchors

A Moodle block that provides an in-page table-of-contents / anchors to sections and modules on the course main page.

Features:
- Links to section anchors (#section-<n>) and module anchors (#module-<cmid>).
- Respects module visibility and availability rules by using get_fast_modinfo() and cm_info->uservisible.
- Shows items that are 'greyed out' (unavailable but visible) with a label, hides items not visible to the user.
- Smooth scrolls to anchors when present on the same page.

Install: unzip into `moodle/public/blocks/` and visit Notifications to install.

Notes:
- This plugin assumes your course format and theme output section and module elements with IDs like `section-<n>` and `module-<cmid>`.
- You may need to tune the scroll offset for your theme header height.
- Tested with Moodle 5.1.0