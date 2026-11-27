<div wire:key="grid-{{ $entityKey }}">

    @php
    $primaryKey = $config['primary_key'] ?? 'id';
    $nameField = $config['name_field'] ?? $primaryKey;
    $entityName = $config['entity_name'] ?? 'السجلات';
    $entitySingle = $config['entity_singular'] ?? 'سجل';

    $mainIcon = $config['icon'] ?? 'fas fa-table';
    $statusConfig = $config['status'] ?? [];
    $relationsCfg = $config['relations'] ?? [];

    $statusLabels = $statusConfig['labels'] ?? [
    'active' => 'نشط',
    'inactive' => 'غير نشط',
    'blocked' => 'محظور',
    ];
    @endphp

    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        .gg-wrap {
            font-family: 'Tajawal', system-ui, sans-serif;
            background: #F7F9FC;
            min-height: 100vh;
            color: #1E293B;
        }

        .gg-wrap * {
            box-sizing: border-box;
        }

        /* ====== Toolbar ====== */
        .gg-toolbar {
            background: #fff;
            border-bottom: 1px solid #E2E8F0;
            padding: .85rem 1.2rem;
            display: flex;
            align-items: center;
            gap: .8rem;
            flex-wrap: wrap;
        }

        .gg-toolbar-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0F2B46, #1B4D7A);
            color: #E8CB5C;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            box-shadow: 0 6px 18px rgba(15, 43, 70, .25);
            flex-shrink: 0;
        }

        .gg-toolbar-text h1 {
            font-size: 1.1rem;
            font-weight: 800;
            color: #0F2B46;
            margin: 0 0 .15rem;
        }

        .gg-toolbar-text p {
            font-size: .74rem;
            color: #64748B;
            margin: 0;
        }

        .gg-toolbar-actions {
            margin-inline-start: auto;
            display: flex;
            gap: .4rem;
            flex-wrap: wrap;
        }

        .gg-btn {
            padding: .5rem 1rem;
            border-radius: 8px;
            border: none;
            font-family: inherit;
            font-size: .8rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            transition: all .25s ease;
            height: 36px;
            white-space: nowrap;
        }

        .gg-btn-primary {
            background: linear-gradient(135deg, #C9A227, #E8CB5C);
            color: #0F2B46;
            box-shadow: 0 3px 10px rgba(201, 162, 39, .35);
        }

        .gg-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(201, 162, 39, .5);
        }

        .gg-btn-blue {
            background: linear-gradient(135deg, #1B4D7A, #2563EB);
            color: #fff;
            box-shadow: 0 3px 10px rgba(27, 77, 122, .35);
        }

        .gg-btn-blue:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(27, 77, 122, .5);
        }

        /* ====== Filters ====== */
        .gg-filters {
            background: #fff;
            border-bottom: 1px solid #E2E8F0;
            padding: .9rem 1.2rem;
        }

        .gg-filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: .55rem;
        }

        .gg-field {
            display: flex;
            flex-direction: column;
            gap: .25rem;
        }

        .gg-field-wide {
            grid-column: span 2;
        }

        .gg-label {
            font-size: .68rem;
            font-weight: 700;
            color: #64748B;
            display: flex;
            align-items: center;
            gap: .25rem;
        }

        .gg-label i {
            color: #C9A227;
            font-size: .68rem;
        }

        .gg-input,
        .gg-select {
            width: 100%;
            padding: .5rem .7rem;
            font-family: inherit;
            font-size: .8rem;
            background: #EEF2F7;
            border: 1.5px solid transparent;
            border-radius: 8px;
            color: #1E293B;
            outline: none;
            transition: all .25s ease;
            height: 36px;
        }

        .gg-input:focus,
        .gg-select:focus {
            background: #fff;
            border-color: #1B4D7A;
            box-shadow: 0 0 0 3px rgba(27, 77, 122, .1);
        }

        .gg-search-wrap {
            position: relative;
        }

        .gg-search-wrap i {
            position: absolute;
            right: .7rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            font-size: .75rem;
            pointer-events: none;
        }

        .gg-search-wrap input {
            padding-right: 2rem;
        }

        .gg-btn-clear {
            background: #fff;
            color: #64748B;
            border: 1.5px solid #E2E8F0;
            padding: .5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: .78rem;
            font-weight: 600;
            font-family: inherit;
            height: 36px;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            transition: all .25s ease;
        }

        .gg-btn-clear:hover {
            background: #FEF2F2;
            color: #DC2626;
            border-color: #DC2626;
        }

        /* ====== Table ====== */
        .gg-content {
            padding: 1rem 1.2rem;
        }

        .gg-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(15, 43, 70, .06);
            overflow: hidden;
        }

        .gg-table-wrap {
            overflow-x: auto;
        }

        .gg-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        .gg-table thead {
            background: linear-gradient(135deg, rgba(15, 43, 70, .03), rgba(201, 162, 39, .05));
            border-bottom: 2px solid #E2E8F0;
        }

        .gg-table th {
            padding: .75rem .85rem;
            font-size: .7rem;
            font-weight: 800;
            color: #0F2B46;
            text-align: right;
            white-space: nowrap;
            letter-spacing: .02em;
        }

        .gg-table td {
            padding: .7rem .85rem;
            font-size: .8rem;
            color: #1E293B;
            border-bottom: 1px solid #EEF2F7;
            vertical-align: middle;
        }

        .gg-table tbody tr {
            transition: background .2s ease;
        }

        .gg-table tbody tr:hover {
            background: #F7F9FC;
        }

        .gg-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* ====== Cells ====== */
        .gg-user {
            display: flex;
            align-items: center;
            gap: .55rem;
        }

        .gg-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #0F2B46, #1B4D7A);
            color: #E8CB5C;
            font-weight: 800;
            font-size: .85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
        }

        .gg-avatar.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: -2px;
            width: 12px;
            height: 12px;
            background: #059669;
            border: 2px solid #fff;
            border-radius: 50%;
        }

        .gg-avatar.inactive::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: -2px;
            width: 12px;
            height: 12px;
            background: #DC2626;
            border: 2px solid #fff;
            border-radius: 50%;
        }

        .gg-avatar.blocked {
            background: linear-gradient(135deg, #64748B, #94A3B8);
            color: #fff;
        }

        .gg-user-name {
            font-weight: 700;
            color: #1E293B;
            font-size: .85rem;
            margin-bottom: .1rem;
        }

        .gg-user-sub {
            font-size: .7rem;
            color: #64748B;
        }

        .gg-pill {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .25rem .65rem;
            border-radius: 999px;
            font-size: .7rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .gg-pill.active {
            background: rgba(5, 150, 105, .12);
            color: #059669;
        }

        .gg-pill.inactive {
            background: rgba(220, 38, 38, .1);
            color: #DC2626;
        }

        .gg-pill.blocked {
            background: rgba(220, 38, 38, .15);
            color: #DC2626;
        }

        .gg-pill.sky {
            background: rgba(2, 132, 199, .1);
            color: #0284C7;
        }

        .gg-pill.gold {
            background: rgba(201, 162, 39, .12);
            color: #92710A;
        }

        .gg-pill.gray {
            background: #EEF2F7;
            color: #64748B;
        }

        /* ====== Actions ====== */
        .gg-actions {
            display: flex;
            gap: .3rem;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        .gg-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1.5px solid #E2E8F0;
            background: #fff;
            cursor: pointer;
            font-size: .75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all .2s ease;
            color: #64748B;
        }

        .gg-action-btn:hover {
            transform: translateY(-1px);
        }

        .gg-action-btn.view:hover {
            background: rgba(2, 132, 199, .08);
            color: #0284C7;
            border-color: rgba(2, 132, 199, .3);
        }

        .gg-action-btn.edit:hover {
            background: rgba(27, 77, 122, .08);
            color: #1B4D7A;
            border-color: rgba(27, 77, 122, .3);
        }

        .gg-action-btn.block:hover {
            background: rgba(217, 119, 6, .08);
            color: #D97706;
            border-color: rgba(217, 119, 6, .3);
        }

        .gg-action-btn.unblock:hover {
            background: rgba(5, 150, 105, .08);
            color: #059669;
            border-color: rgba(5, 150, 105, .3);
        }

        .gg-action-btn.delete:hover {
            background: rgba(220, 38, 38, .08);
            color: #DC2626;
            border-color: rgba(220, 38, 38, .3);
        }

        /* ====== Empty ====== */
        .gg-empty {
            text-align: center;
            padding: 3rem 1rem;
            color: #94A3B8;
        }

        .gg-empty i {
            font-size: 2.5rem;
            margin-bottom: .8rem;
            display: block;
            opacity: .5;
        }

        .gg-empty h3 {
            font-size: 1rem;
            color: #64748B;
            margin: 0 0 .3rem;
        }

        .gg-empty p {
            font-size: .82rem;
            margin: 0;
        }

        /* ====== Pagination ====== */
        .gg-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .75rem 1rem;
            background: #fff;
            border-top: 1px solid #E2E8F0;
            flex-wrap: wrap;
            gap: .5rem;
        }

        .gg-pagination-info {
            font-size: .75rem;
            color: #64748B;
        }

        .gg-pagination-controls {
            display: flex;
            gap: .25rem;
        }

        .gg-page-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 .5rem;
            border: 1.5px solid #E2E8F0;
            background: #fff;
            color: #64748B;
            border-radius: 6px;
            cursor: pointer;
            font-size: .78rem;
            font-weight: 600;
            font-family: inherit;
            transition: all .2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .gg-page-btn:hover:not(:disabled) {
            background: rgba(27, 77, 122, .06);
            color: #1B4D7A;
            border-color: rgba(27, 77, 122, .3);
        }

        .gg-page-btn.active {
            background: #1B4D7A;
            color: #fff;
            border-color: #1B4D7A;
        }

        .gg-page-btn:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        /* ====== Modals ====== */
        .gg-overlay {
            position: fixed;
            inset: 0;
            z-index: 1000;
            background: rgba(15, 43, 70, .5);
            backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            animation: ggFade .2s ease;
        }

        @keyframes ggFade {
            from {
                opacity: 0
            }

            to {
                opacity: 1
            }
        }

        .gg-modal {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 12px 40px rgba(15, 43, 70, .25);
            width: 100%;
            max-width: 640px;
            max-height: 92vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            animation: ggModalUp .3s cubic-bezier(.34, 1.56, .64, 1);
        }

        .gg-modal.small {
            max-width: 460px;
        }

        .gg-modal.large {
            max-width: 820px;
        }

        @keyframes ggModalUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(.96)
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1)
            }
        }

        .gg-modal-header {
            padding: .9rem 1.15rem;
            background: linear-gradient(135deg, #0F2B46, #1B4D7A);
            color: #fff;
            display: flex;
            align-items: center;
            gap: .65rem;
            position: relative;
        }

        .gg-modal-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #C9A227, #E8CB5C, #C9A227);
        }

        .gg-modal-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #C9A227, #E8CB5C);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0F2B46;
            font-size: .95rem;
            flex-shrink: 0;
        }

        .gg-modal-title h2 {
            font-size: .98rem;
            font-weight: 700;
            margin: 0 0 .05rem;
        }

        .gg-modal-title p {
            font-size: .7rem;
            color: rgba(255, 255, 255, .75);
            margin: 0;
        }

        .gg-modal-close {
            margin-inline-start: auto;
            width: 30px;
            height: 30px;
            border-radius: 7px;
            background: rgba(255, 255, 255, .1);
            border: none;
            color: #fff;
            cursor: pointer;
            font-size: .8rem;
            transition: background .2s ease;
        }

        .gg-modal-close:hover {
            background: rgba(220, 38, 38, .3);
        }

        .gg-modal-body {
            padding: 1.1rem;
            overflow-y: auto;
            flex: 1;
        }

        .gg-modal-footer {
            padding: .8rem 1.15rem;
            border-top: 1px solid #E2E8F0;
            background: #F7F9FC;
            display: flex;
            gap: .4rem;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        .gg-btn-secondary {
            background: #fff;
            color: #1E293B;
            border: 1.5px solid #E2E8F0;
        }

        .gg-btn-secondary:hover {
            background: #F7F9FC;
        }

        .gg-btn-danger {
            background: linear-gradient(135deg, #DC2626, #EF4444);
            color: #fff;
            box-shadow: 0 3px 10px rgba(220, 38, 38, .3);
        }

        .gg-btn-danger:hover {
            transform: translateY(-1px);
        }

        .gg-btn-warning {
            background: linear-gradient(135deg, #D97706, #F59E0B);
            color: #fff;
            box-shadow: 0 3px 10px rgba(217, 119, 6, .3);
        }

        .gg-btn-success {
            background: linear-gradient(135deg, #059669, #10B981);
            color: #fff;
            box-shadow: 0 3px 10px rgba(5, 150, 105, .3);
        }

        /* ====== Details in View Modal ====== */
        .gg-details-header {
            display: flex;
            align-items: center;
            gap: .85rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #E2E8F0;
            margin-bottom: 1rem;
        }

        .gg-details-avatar {
            width: 64px;
            height: 64px;
            border-radius: 14px;
            background: linear-gradient(135deg, #0F2B46, #1B4D7A);
            color: #E8CB5C;
            font-weight: 800;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
        }

        .gg-details-avatar.active::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: -4px;
            width: 16px;
            height: 16px;
            background: #059669;
            border: 3px solid #fff;
            border-radius: 50%;
        }

        .gg-details-avatar.inactive::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: -4px;
            width: 16px;
            height: 16px;
            background: #DC2626;
            border: 3px solid #fff;
            border-radius: 50%;
        }

        .gg-details-avatar.blocked {
            background: linear-gradient(135deg, #64748B, #94A3B8);
            color: #fff;
        }

        .gg-details-name {
            font-size: 1.05rem;
            font-weight: 800;
            color: #0F2B46;
            margin-bottom: .2rem;
        }

        .gg-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: .5rem;
            margin-bottom: 1rem;
        }

        .gg-detail-item {
            background: #F7F9FC;
            border-radius: 10px;
            padding: .6rem .75rem;
            border: 1px solid #E2E8F0;
        }

        .gg-detail-item-label {
            font-size: .65rem;
            color: #64748B;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: .25rem;
            margin-bottom: .2rem;
        }

        .gg-detail-item-label i {
            color: #C9A227;
        }

        .gg-detail-item-value {
            font-size: .82rem;
            color: #1E293B;
            font-weight: 600;
            word-break: break-word;
        }

        .gg-detail-item-value.empty {
            color: #94A3B8;
            font-style: italic;
            font-weight: 400;
        }

        /* ====== Relations ====== */
        .gg-relations {
            margin-top: 1.2rem;
            padding-top: 1.2rem;
            border-top: 1px dashed #E2E8F0;
        }

        .gg-relations-title {
            font-size: .85rem;
            font-weight: 800;
            color: #0F2B46;
            display: flex;
            align-items: center;
            gap: .4rem;
            margin-bottom: .6rem;
        }

        .gg-relations-title i {
            color: #C9A227;
        }

        .gg-relations-title .gg-badge {
            background: #EEF2F7;
            color: #1B4D7A;
            padding: .1rem .55rem;
            border-radius: 999px;
            font-size: .68rem;
            font-weight: 700;
        }

        .gg-rel-list {
            display: flex;
            flex-direction: column;
            gap: .4rem;
        }

        .gg-rel-item {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .55rem .7rem;
            background: #F7F9FC;
            border: 1.5px solid #E2E8F0;
            border-radius: 10px;
        }

        .gg-rel-item.blocked {
            background: rgba(220, 38, 38, .05);
            border-color: rgba(220, 38, 38, .2);
        }

        .gg-rel-avatar {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: linear-gradient(135deg, #0284C7, #38BDF8);
            color: #fff;
            font-weight: 700;
            font-size: .8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .gg-rel-avatar.blocked {
            background: linear-gradient(135deg, #64748B, #94A3B8);
        }

        .gg-rel-info {
            flex: 1;
            min-width: 0;
        }

        .gg-rel-name {
            font-size: .82rem;
            font-weight: 700;
            color: #1E293B;
            margin-bottom: .1rem;
        }

        .gg-rel-meta {
            display: flex;
            align-items: center;
            gap: .4rem;
            flex-wrap: wrap;
            font-size: .7rem;
            color: #64748B;
        }

        .gg-rel-meta span {
            display: flex;
            align-items: center;
            gap: .2rem;
        }

        /* ====== Confirm ====== */
        .gg-confirm {
            text-align: center;
            padding: .5rem 0;
        }

        .gg-confirm-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin: 0 auto .75rem;
        }

        .gg-confirm-icon.warning {
            background: rgba(217, 119, 6, .1);
            color: #D97706;
        }

        .gg-confirm-icon.danger {
            background: rgba(220, 38, 38, .1);
            color: #DC2626;
        }

        .gg-confirm-icon.success {
            background: rgba(5, 150, 105, .1);
            color: #059669;
        }

        .gg-confirm h3 {
            font-size: .95rem;
            font-weight: 700;
            color: #1E293B;
            margin: 0 0 .3rem;
        }

        .gg-confirm p {
            font-size: .78rem;
            color: #64748B;
            margin: 0;
            line-height: 1.5;
        }

        .gg-confirm strong {
            color: #0F2B46;
        }

        /* ====== Toast ====== */
        .gg-toast {
            position: fixed;
            bottom: 1.25rem;
            left: 50%;
            transform: translateX(-50%) translateY(150%);
            background: #0F2B46;
            color: #fff;
            padding: .65rem 1.2rem;
            border-radius: 12px;
            box-shadow: 0 12px 40px rgba(15, 43, 70, .3);
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .8rem;
            font-weight: 600;
            z-index: 2000;
            transition: transform .4s cubic-bezier(.34, 1.56, .64, 1);
            max-width: 90vw;
        }

        .gg-toast.show {
            transform: translateX(-50%) translateY(0);
        }

        .gg-toast.success {
            border-right: 4px solid #059669;
        }

        .gg-toast.error {
            border-right: 4px solid #DC2626;
        }

        .gg-toast.success i {
            color: #059669;
        }

        .gg-toast.error i {
            color: #DC2626;
        }

        /* ====== Responsive ====== */
        @media (max-width:768px) {
            .gg-toolbar {
                padding: .7rem .9rem;
            }

            .gg-toolbar-text h1 {
                font-size: .95rem;
            }

            .gg-toolbar-actions {
                width: 100%;
            }

            .gg-btn {
                flex: 1;
                justify-content: center;
            }

            .gg-content {
                padding: .75rem;
            }

            .gg-filters {
                padding: .75rem .9rem;
            }

            .gg-table th,
            .gg-table td {
                padding: .55rem .6rem;
                font-size: .72rem;
            }

            .gg-modal-footer {
                flex-direction: column-reverse;
            }

            .gg-modal-footer .gg-btn {
                width: 100%;
            }
        }

        .gg-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(15, 43, 70, 0.65);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-y: auto;
        }

        .gg-modal-content {
            width: 100%;
            max-width: 1000px;
            max-height: 90vh;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            animation: ggModalShow 0.2s ease-out;
        }

        .gg-modal-header {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px 24px;
            background: #0F2B46;
            color: #fff;
            flex-shrink: 0;
        }

        .gg-modal-title {
            flex: 1;
        }

        .gg-modal-title h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
        }

        .gg-modal-title p {
            margin: 5px 0 0;
            color: #CBD5E1;
            font-size: 13px;
        }

        .gg-modal-close {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-size: 22px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
        }

        .gg-modal-close:hover {
            background: #DC2626;
            transform: rotate(90deg);
        }

        .gg-modal-body {
            padding: 24px;
            overflow-y: auto;
            flex: 1;
            min-height: 0;
        }

        @keyframes ggModalShow {
            from {
                opacity: 0;
                transform: translateY(15px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (max-width: 768px) {
            .gg-modal-overlay {
                padding: 10px;
            }

            .gg-modal-content {
                max-height: 95vh;
            }

            .gg-modal-body {
                padding: 16px;
            }
        }

        /* =========================================================
   ROYAL ESTATE — DETAILS MODAL
========================================================= */

        .gg-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            padding: 24px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: rgba(10, 27, 44, .72);
            backdrop-filter: blur(6px);
            overflow-y: auto;
        }

        /* Main Modal */
        .gg-modal-content {
            width: 100%;
            max-width: 1050px;
            max-height: 92vh;

            display: flex;
            flex-direction: column;

            background: #F7F9FC;
            border: 1px solid rgba(255, 255, 255, .5);
            border-radius: 20px;

            overflow: hidden;

            box-shadow: 0 25px 80px rgba(0, 0, 0, .3);

            animation: royalDetailsEnter .25s ease-out;
        }

        /* Header */
        .gg-details-header {
            position: relative;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;

            padding: 25px 30px;

            background: linear-gradient(120deg, #0F2B46, #1B4D7A);
            color: #fff;

            flex-shrink: 0;
        }

        .gg-details-heading {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }

        .gg-details-icon {
            width: 58px;
            height: 58px;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 16px;
            background: rgba(201, 162, 39, .16);
            border: 1px solid rgba(232, 203, 92, .45);

            color: #E8CB5C;
            font-size: 25px;
        }

        .gg-details-eyebrow {
            display: block;
            margin-bottom: 5px;

            color: #E8CB5C;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .gg-details-header h2 {
            margin: 0;
            color: #fff;
            font-size: 21px;
            font-weight: 800;
        }

        .gg-details-header p {
            margin: 7px 0 0;
            color: #D6E2EF;
            font-size: 13px;
        }

        .gg-details-close {
            width: 42px;
            height: 42px;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 12px;

            background: rgba(255, 255, 255, .1);
            color: #fff;

            font-size: 21px;
            cursor: pointer;
            transition: .2s;
        }

        .gg-details-close:hover {
            background: #DC2626;
            border-color: #DC2626;
            transform: rotate(90deg);
        }

        /* Body */
        .gg-modal-body {
            padding: 28px;
            overflow-y: auto;
            flex: 1;
            min-height: 0;
        }

        /* Section Heading */
        .gg-details-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;

            margin-bottom: 18px;
        }

        .gg-details-section-label {
            display: block;
            margin-bottom: 5px;

            color: #94A3B8;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .gg-details-section-heading h3 {
            margin: 0;
            color: #0F2B46;
            font-size: 17px;
            font-weight: 800;
        }

        .gg-details-count {
            padding: 7px 13px;

            border-radius: 20px;
            background: #E8EEF5;
            color: #1B4D7A;

            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* Details Grid */
        .gg-details-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .gg-detail-item {
            min-width: 0;
            padding: 17px;

            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 13px;

            transition: .2s;
        }

        .gg-detail-item:hover {
            border-color: #C9A227;
            box-shadow: 0 5px 18px rgba(15, 43, 70, .06);
            transform: translateY(-2px);
        }

        .gg-detail-item-label {
            display: flex;
            align-items: center;
            gap: 9px;

            margin-bottom: 11px;

            color: #64748B;
            font-size: 12px;
            font-weight: 600;
        }

        .gg-detail-field-icon {
            width: 28px;
            height: 28px;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 8px;
            background: #EEF3F8;
            color: #1B4D7A;
        }

        .gg-detail-item-value {
            color: #0F2B46;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        /* Relations */
        .gg-details-relation-section {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #E2E8F0;
        }

        .gg-rel-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .gg-rel-item {
            display: flex;
            align-items: center;
            gap: 13px;

            min-width: 0;
            padding: 14px;

            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 13px;

            transition: .2s;
        }

        .gg-rel-item:hover {
            border-color: #C9A227;
            background: #FFFEFA;
        }

        .gg-rel-avatar {
            width: 43px;
            height: 43px;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 12px;
            background: linear-gradient(135deg, #0F2B46, #1B4D7A);

            color: #E8CB5C;
            font-size: 17px;
            font-weight: 800;
        }

        .gg-rel-info {
            min-width: 0;
            flex: 1;
        }

        .gg-rel-name {
            margin-bottom: 6px;
            color: #0F2B46;
            font-size: 13px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .gg-rel-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;

            color: #64748B;
            font-size: 11px;
        }

        .gg-rel-meta span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .gg-rel-arrow {
            color: #C9A227;
            font-size: 12px;
        }

        /* Empty Relations */
        .gg-details-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;

            padding: 30px;

            border: 1px dashed #CBD5E1;
            border-radius: 14px;

            color: #94A3B8;
            font-size: 13px;
        }

        .gg-details-empty i {
            font-size: 28px;
            color: #C9A227;
        }

        /* Footer */
        .gg-details-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;

            padding: 16px 28px;

            background: #fff;
            border-top: 1px solid #E2E8F0;

            flex-shrink: 0;
        }

        .gg-details-footer>span {
            display: flex;
            align-items: center;
            gap: 8px;

            color: #64748B;
            font-size: 11px;
        }

        .gg-details-footer>span i {
            color: #059669;
        }

        .gg-details-footer-close {
            display: flex;
            align-items: center;
            gap: 8px;

            padding: 10px 19px;

            border: none;
            border-radius: 9px;

            background: #0F2B46;
            color: #fff;

            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .gg-details-footer-close:hover {
            background: #1B4D7A;
            transform: translateY(-1px);
        }

        /* Animation */
        @keyframes royalDetailsEnter {
            from {
                opacity: 0;
                transform: translateY(15px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Responsive */
        @media (max-width: 900px) {
            .gg-details-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .gg-modal-overlay {
                padding: 8px;
            }

            .gg-modal-content {
                max-height: 96vh;
                border-radius: 14px;
            }

            .gg-details-header {
                padding: 17px;
            }

            .gg-details-icon {
                width: 45px;
                height: 45px;
                font-size: 20px;
            }

            .gg-details-header h2 {
                font-size: 17px;
            }

            .gg-modal-body {
                padding: 17px;
            }

            .gg-details-grid,
            .gg-rel-list {
                grid-template-columns: 1fr;
            }

            .gg-details-footer {
                padding: 13px 16px;
            }
        }

        /* Compact Create / Edit Modal */
        .gg-modal.large {
            width: min(850px, 94vw);
            max-width: 850px;
            max-height: 80vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border-radius: 16px;
        }

        /* Fixed Header */
        .gg-modal.large .gg-modal-header {
            flex-shrink: 0;
        }

        /* Scrollable Form Body */
        .gg-modal.large .gg-modal-body {
            flex: 1;
            min-height: 0;
            max-height: calc(80vh - 145px);
            overflow-y: auto;
            overflow-x: hidden;
            padding: 16px 20px;
        }

        /* Compact Fields Grid */
        .gg-modal.large .gg-details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        /* Compact Field */
        .gg-modal.large .gg-detail-item {
            min-width: 0;
            padding: 10px;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            background: #fff;
        }

        /* Fixed Footer */
        .gg-modal.large .gg-modal-footer {
            flex-shrink: 0;
            padding: 12px 20px;
            border-top: 1px solid #E2E8F0;
            background: #fff;
        }

        /* Scrollbar */
        .gg-modal.large .gg-modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .gg-modal.large .gg-modal-body::-webkit-scrollbar-thumb {
            background: #C9A227;
            border-radius: 10px;
        }

        .gg-modal.large .gg-modal-body::-webkit-scrollbar-track {
            background: #EEF2F7;
        }

        /* Mobile */
        @media (max-width: 600px) {
            .gg-modal.large {
                width: 95vw;
                max-height: 88vh;
            }

            .gg-modal.large .gg-modal-body {
                max-height: calc(88vh - 145px);
                padding: 12px;
            }

            .gg-modal.large .gg-details-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <div class="gg-wrap">

        {{-- Toolbar --}}
        <div class="gg-toolbar">

            <div class="gg-toolbar-icon">
                <i class="{{ $mainIcon }}"></i>
            </div>

            <div class="gg-toolbar-text">
                <h1>{{ $config['title'] ?? 'إدارة '.$entityName }}</h1>
                <p>{{ $config['subtitle'] ?? 'عرض وإدارة '.$entityName }}</p>
            </div>

            <div class="gg-toolbar-actions">
                @if (!empty($config['actions']['create']))
                <button type="button" class="gg-btn gg-btn-primary" wire:click="openRecordModal">

                    <i class="fas fa-plus"></i>
                    إضافة {{ $entitySingle }}

                </button>
                @endif
            </div>

        </div>

        {{-- Filters --}}
        <div class="gg-filters">

            <div class="gg-filters-grid">

                {{-- Search --}}
                <div class="gg-field gg-field-wide">

                    <label class="gg-label">
                        <i class="fas fa-search"></i>
                        بحث
                    </label>

                    <div class="gg-search-wrap">
                        <i class="fas fa-search"></i>

                        <input type="text" class="gg-input" wire:model.live.debounce.400ms="search"
                            placeholder="بحث في {{ $entityName }}...">
                    </div>

                </div>

                {{-- Dynamic filters --}}
                @foreach (($config['filters'] ?? []) as $filter)

                @php
                $fk = $filter['key'] ?? null;
                $ftype = $filter['type'] ?? 'select';
                @endphp

                @if ($fk && !in_array($ftype, ['sort', 'search'], true))

                <div class="gg-field">

                    <label class="gg-label">
                        <i class="{{ $filter['icon'] ?? 'fas fa-filter' }}"></i>
                        {{ $filter['label'] ?? $fk }}
                    </label>

                    @if ($ftype === 'date')

                    <input type="date" class="gg-input" wire:model.live="filters.{{ $fk }}">

                    @elseif ($ftype === 'number')

                    <input type="number" class="gg-input" wire:model.live="filters.{{ $fk }}">

                    @else

                    @php
                    $source = $filter['options_source'] ?? null;
                    $filterOptions = $source
                    ? ($lookups[$source] ?? [])
                    : ($filter['options'] ?? [
                    ['value' => 'all', 'label' => 'الكل']
                    ]);
                    @endphp

                    <select class="gg-select" wire:model.live="filters.{{ $fk }}">

                        <option value="all">الكل</option>

                        @foreach ($filterOptions as $option)

                        @php
                        $optionValue = $option['value'] ?? $option['id'] ?? '';
                        $optionLabel = $option['label'] ?? $option['name'] ?? '';
                        @endphp

                        <option value="{{ $optionValue }}">
                            {{ $optionLabel }}
                        </option>

                        @endforeach

                    </select>

                    @endif

                </div>

                @endif

                @endforeach

                {{-- Sort --}}
                @foreach (($config['filters'] ?? []) as $filter)

                @if (($filter['type'] ?? '') === 'sort')

                <div class="gg-field">

                    <label class="gg-label">
                        <i class="fas fa-sort"></i>
                        الترتيب
                    </label>

                    <select class="gg-select" wire:model.live="filters.{{ $filter['key'] ?? 'sort' }}">

                        @foreach (($filter['options'] ?? []) as $option)

                        <option value="{{ $option['value'] }}">
                            {{ $option['label'] }}
                        </option>

                        @endforeach

                    </select>

                </div>

                @endif

                @endforeach

                {{-- Clear filters --}}
                <div class="gg-field" style="justify-content:flex-end;">

                    <label class="gg-label">&nbsp;</label>

                    <button type="button" class="gg-btn-clear" wire:click="clearFilters">

                        <i class="fas fa-rotate-left"></i>
                        مسح الفلاتر

                    </button>

                </div>

            </div>

        </div>

        {{-- Records --}}
        <div class="gg-content">

            <div class="gg-card">

                @if ($records->isEmpty())

                <div class="gg-empty">

                    <i class="fas fa-inbox"></i>

                    <h3>لا توجد {{ $entityName }}</h3>

                    <p>لم يتم العثور على أي نتائج مطابقة.</p>

                </div>

                @else

                <div class="gg-table-wrap">

                    <table class="gg-table">

                        <thead>

                            <tr>

                                <th style="width:220px;">
                                    {{ $entitySingle }}
                                </th>

                                @foreach (($config['main_fields'] ?? []) as $field)

                                @php
                                $key = $field['key'] ?? '';
                                $isList = $field['show_in_list'] ?? false;

                                $isName = in_array(
                                $key,
                                [$nameField, 'phone', 'id_number'],
                                true
                                );
                                @endphp

                                @if (
                                ($isList || $isName) &&
                                !in_array($key, [
                                'full_name',
                                'name',
                                'notes',
                                'address',
                                'status'
                                ], true)
                                )

                                <th>
                                    {{ $field['label'] ?? $key }}
                                </th>

                                @endif

                                @endforeach

                                <th>الحالة</th>

                                <th style="width:160px;text-align:left;">
                                    الإجراءات
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($records as $record)

                            @php
                            $row = (array) $record;

                            $rid = $row[$primaryKey] ?? null;

                            $name = $row[$nameField]
                            ?? $row['full_name']
                            ?? $row['name']
                            ?? '—';

                            $status = $row['status_key'] ?? 'active';

                            $statusLabel = $row['status_label']
                            ?? $statusLabels[$status]
                            ?? $status;
                            @endphp

                            <tr wire:key="row-{{ $rid }}">

                                {{-- Main identity --}}
                                <td>

                                    <div class="gg-user">

                                        <div class="gg-avatar {{ $status }}">
                                            {{ mb_substr((string) $name, 0, 1) ?: '?' }}
                                        </div>

                                        <div>

                                            <div class="gg-user-name">
                                                {{ $name }}
                                            </div>

                                            <div class="gg-user-sub">

                                                @if (!empty($row['phone']))
                                                <i class="fas fa-mobile-screen"></i>
                                                {{ $row['phone'] }}
                                                @endif

                                            </div>

                                        </div>

                                    </div>

                                </td>

                                {{-- Configured columns --}}
                                @foreach (($config['main_fields'] ?? []) as $field)

                                @php
                                $key = $field['key'] ?? '';
                                $column = $field['column'] ?? $key;

                                $isList = $field['show_in_list'] ?? false;

                                $isName = in_array(
                                $key,
                                [$nameField, 'phone', 'id_number'],
                                true
                                );

                                $showColumn = (
                                $isList || $isName
                                ) && !in_array($key, [
                                'full_name',
                                'name',
                                'notes',
                                'address',
                                'status'
                                ], true);
                                @endphp

                                @if ($showColumn)

                                @php
                                $value = $row[$column] ?? null;

                                if (!empty($field['options_source']) || !empty($field['lookup'])) {
                                $options = $this->fieldOptions($field);

                                foreach ($options as $option) {
                                $optionValue = $option['value'] ?? $option['id'] ?? null;

                                if ((string) $optionValue === (string) $value) {
                                $value = $option['label'] ?? $option['name'] ?? $value;
                                break;
                                }
                                }
                                }

                                if (isset($row['_labels'][$column])) {
                                $value = $row['_labels'][$column];
                                }
                                @endphp

                                <td>
                                    {{ is_scalar($value) ? ($value !== '' ? $value : '—') : '—' }}
                                </td>

                                @endif

                                @endforeach

                                {{-- Status --}}
                                <td>

                                    <span class="gg-pill {{ $status }}">

                                        <i class="fas fa-circle" style="font-size:.4rem;"></i>

                                        {{ $statusLabel }}

                                    </span>

                                </td>

                                {{-- Actions --}}
                                <td>

                                    <div class="gg-actions">

                                        {{-- View --}}
                                        @if (!empty($config['actions']['view']))

                                        <button type="button" class="gg-action-btn view"
                                            wire:click="selectRecord({{ $rid }})" title="عرض التفاصيل">

                                            <i class="fas fa-eye"></i>

                                        </button>

                                        @endif

                                        {{-- Edit --}}
                                        @if (!empty($config['actions']['edit']))

                                        <button type="button" class="gg-action-btn edit"
                                            wire:click="openRecordModal({{ (int) $rid }})" wire:loading.attr="disabled"
                                            title="تعديل">

                                            <i class="fas fa-pen"></i>

                                        </button>

                                        @endif

                                        {{-- Status --}}
                                        @if (!empty($config['actions']['status']))

                                        <button type="button"
                                            class="gg-action-btn {{ $status === 'blocked' ? 'unblock' : 'block' }}"
                                            wire:click="toggleRecordStatus({{ (int) $rid }})"
                                            wire:loading.attr="disabled" title="تغيير الحالة">

                                            <i class="fas {{ $status === 'blocked' ? 'fa-unlock' : 'fa-ban' }}"></i>

                                        </button>

                                        @endif

                                        {{-- Delete --}}
                                        @if (!empty($config['actions']['delete']))

                                        <button type="button" class="gg-action-btn delete"
                                            wire:click="openDeleteModal({{ (int) $rid }})" title="حذف">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                <div class="gg-pagination">

                    <div class="gg-pagination-info">

                        عرض {{ $records->firstItem() ?? 0 }}
                        -
                        {{ $records->lastItem() ?? 0 }}
                        من {{ $records->total() }}

                    </div>

                    <div class="gg-pagination-controls">

                        <button type="button" class="gg-page-btn" wire:click="previousPage"
                            @disabled($records->onFirstPage())>

                            <i class="fas fa-chevron-right"></i>

                        </button>

                        @foreach (
                        $records->getUrlRange(
                        max(1, $records->currentPage() - 2),
                        min($records->lastPage(), $records->currentPage() + 2)
                        ) as $page => $url
                        )

                        <button type="button"
                            class="gg-page-btn {{ $page === $records->currentPage() ? 'active' : '' }}"
                            wire:click="gotoPage({{ $page }})">

                            {{ $page }}

                        </button>

                        @endforeach

                        <button type="button" class="gg-page-btn" wire:click="nextPage"
                            @disabled(!$records->hasMorePages())>

                            <i class="fas fa-chevron-left"></i>

                        </button>

                    </div>

                </div>

                @endif

            </div>
        </div>


        {{-- ============================================================
        Selected Record Details — Popup Modal
        ============================================================ --}}

        {{-- ============================================================
        ROYAL ESTATE — RECORD DETAILS MODAL
        ============================================================ --}}

        @if ($selectedRecord && !empty($config['actions']['view']))

        <div class="gg-modal-overlay" wire:key="details-modal-{{ $selectedId }}" wire:click.self="selectRecord(null)">

            <div class="gg-modal-content">

                {{-- Header --}}
                <div class="gg-details-header">

                    <div class="gg-details-heading">

                        <div class="gg-details-icon">
                            <i class="fas fa-id-card"></i>
                        </div>

                        <div>
                            <span class="gg-details-eyebrow">
                                SMART ESTATE
                            </span>

                            <h2>تفاصيل {{ $entitySingle }}</h2>

                            <p>
                                {{ $selectedRecord[$nameField]
                                ?? $selectedRecord['full_name']
                                ?? $selectedRecord['name']
                                ?? '—' }}
                            </p>
                        </div>

                    </div>

                    <button type="button" class="gg-details-close" wire:click="selectRecord(null)"
                        title="إغلاق التفاصيل" aria-label="إغلاق">
                        <i class="fas fa-xmark"></i>
                    </button>

                </div>

                {{-- Body --}}
                <div class="gg-modal-body">

                    {{-- Section Title --}}
                    <div class="gg-details-section-heading">
                        <div>
                            <span class="gg-details-section-label">
                                RECORD INFORMATION
                            </span>
                            <h3>المعلومات الأساسية</h3>
                        </div>

                        <span class="gg-details-count">
                            {{ count($config['main_fields'] ?? []) }} حقل
                        </span>
                    </div>

                    {{-- Main Fields --}}
                    <div class="gg-details-grid">

                        @foreach (($config['main_fields'] ?? []) as $field)

                        @php
                        $key = $field['key'] ?? '';
                        @endphp

                        @if ($key)

                        <div class="gg-detail-item">

                            <div class="gg-detail-item-label">
                                <span class="gg-detail-field-icon">
                                    <i class="{{ $field['icon'] ?? 'fas fa-circle-info' }}"></i>
                                </span>

                                <span>
                                    {{ $field['label'] ?? $key }}
                                </span>
                            </div>


                            <div class="gg-detail-item-value">

                                @if (($field['type'] ?? '') === 'file')

                                @php
                                $fileValue = $selectedRecord[$key] ?? null;
                                $uploadConfig = $field['upload'] ?? [];

                                $disk = $uploadConfig['disk'] ?? 'public';

                                // دعم القيمة النصية أو JSON أو المصفوفة
                                if (is_string($fileValue)) {
                                $decoded = json_decode($fileValue, true);

                                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                $fileValue = $decoded;
                                }
                                }

                                // استخراج مسار الملف
                                $filePath = is_array($fileValue)
                                ? ($fileValue['path'] ?? $fileValue['file'] ?? $fileValue['url'] ?? null)
                                : $fileValue;

                                // اسم الملف
                                $fileName = is_array($fileValue)
                                ? ($fileValue['name'] ?? basename((string) $filePath))
                                : basename((string) $filePath);

                                $isExternalUrl = is_string($filePath)
                                && preg_match('/^https?:\/\//i', $filePath);

                                $fileExists = false;
                                $fileUrl = null;

                                if ($filePath && $isExternalUrl) {
                                $fileUrl = $filePath;
                                $fileExists = true;
                                } elseif ($filePath && is_string($filePath)) {
                                $fileExists = \Illuminate\Support\Facades\Storage::disk($disk)
                                ->exists($filePath);

                                if ($fileExists) {
                                $fileUrl = \Illuminate\Support\Facades\Storage::disk($disk)
                                ->url($filePath);
                                }
                                }

                                $extension = strtolower(pathinfo((string) $filePath, PATHINFO_EXTENSION));

                                $imageExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

                                $isImage = in_array($extension, $imageExtensions, true);
                                $isPdf = $extension === 'pdf';
                                @endphp

                                @if ($fileExists && $fileUrl)

                                @if ($isImage)

                                {{-- Image Preview --}}
                                <div class="gg-file-preview">

                                    <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer"
                                        class="gg-image-link">

                                        <img src="{{ $fileUrl }}" alt="{{ $field['label'] ?? $key }}"
                                            class="gg-detail-image" loading="lazy">

                                        <span class="gg-image-overlay">
                                            <i class="fas fa-expand"></i>
                                            عرض الصورة
                                        </span>

                                    </a>

                                    <div class="gg-file-name">
                                        <i class="fas fa-image"></i>
                                        {{ $fileName }}
                                    </div>

                                </div>

                                @else

                                {{-- PDF and Other Files --}}
                                <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer"
                                    class="gg-detail-file-link">

                                    <span class="gg-file-icon {{ $isPdf ? 'pdf' : 'document' }}">
                                        <i class="fas {{ $isPdf ? 'fa-file-pdf' : 'fa-file-lines' }}"></i>
                                    </span>

                                    <span class="gg-file-information">
                                        <strong>{{ $fileName ?: 'ملف مرفق' }}</strong>
                                        <small>
                                            {{ $isPdf ? 'ملف PDF' : 'ملف مرفق' }}
                                        </small>
                                    </span>

                                    <span class="gg-file-open">
                                        <i class="fas fa-arrow-up-right-from-square"></i>
                                    </span>

                                </a>

                                @endif

                                @else

                                <span class="gg-file-empty">
                                    <i class="fas fa-paperclip"></i>
                                    لا يوجد ملف مرفق
                                </span>

                                @endif

                                @else

                                {{-- Normal Fields --}}
                                {{ $this->displayValue($selectedRecord, $key) }}

                                @endif

                            </div>


                        </div>

                        @endif

                        @endforeach

                    </div>

                    {{-- Relations --}}
                    @foreach ($relationsCfg as $relName => $relDef)

                    @if (!empty($relDef['enabled']) && ($relDef['type'] ?? 'hasMany') === 'hasMany')

                    @php
                    $relItems = $selectedRecord[$relName] ?? [];
                    $relTitle = $relDef['title'] ?? $relName;
                    @endphp

                    <div class="gg-details-relation-section">

                        <div class="gg-details-section-heading">

                            <div>
                                <span class="gg-details-section-label">
                                    RELATED RECORDS
                                </span>

                                <h3>{{ $relTitle }}</h3>
                            </div>

                            <span class="gg-details-count">
                                {{ count($relItems) }} عنصر
                            </span>

                        </div>

                        @if (empty($relItems))

                        <div class="gg-details-empty">
                            <i class="fas fa-folder-open"></i>
                            <span>لا توجد عناصر مرتبطة بهذا السجل</span>
                        </div>

                        @else

                        <div class="gg-rel-list">

                            @foreach ($relItems as $relRow)

                            @php
                            $relRow = (array) $relRow;

                            $relNameValue = $relRow[$relDef['name_field'] ?? 'name']
                            ?? $relRow['full_name']
                            ?? $relRow['name']
                            ?? '—';
                            @endphp

                            <div class="gg-rel-item">

                                <div class="gg-rel-avatar">
                                    {{ mb_substr((string) $relNameValue, 0, 1) ?: '?' }}
                                </div>

                                <div class="gg-rel-info">

                                    <div class="gg-rel-name">
                                        {{ $relNameValue }}
                                    </div>

                                    <div class="gg-rel-meta">

                                        @if (!empty($relRow['phone']))
                                        <span>
                                            <i class="fas fa-phone"></i>
                                            {{ $relRow['phone'] }}
                                        </span>
                                        @endif

                                        @if (!empty($relRow['email']))
                                        <span>
                                            <i class="fas fa-envelope"></i>
                                            {{ $relRow['email'] }}
                                        </span>
                                        @endif

                                    </div>

                                </div>

                                <div class="gg-rel-arrow">
                                    <i class="fas fa-chevron-left"></i>
                                </div>

                            </div>

                            @endforeach

                        </div>

                        @endif

                    </div>

                    @endif

                    @endforeach

                </div>

                {{-- Footer --}}
                <div class="gg-details-footer">

                    <span>
                        <i class="fas fa-shield-halved"></i>
                        بيانات المؤسسة الحالية
                    </span>

                    <button type="button" class="gg-details-footer-close" wire:click="selectRecord(null)">
                        <i class="fas fa-check"></i>
                        إغلاق التفاصيل
                    </button>

                </div>

            </div>

        </div>

        @endif


        {{-- Create / Edit Modal --}}
        @if ($showRecordModal)

        <div class="gg-overlay" wire:click.self="closeRecordModal">

            <div class="gg-modal large">

                <div class="gg-modal-header">

                    <div class="gg-modal-icon">
                        <i class="fas {{ $editingId ? 'fa-pen' : 'fa-plus' }}"></i>
                    </div>

                    <div class="gg-modal-title">
                        <h2>
                            {{ $editingId ? 'تعديل '.$entitySingle : 'إضافة '.$entitySingle }}
                        </h2>

                        <p>
                            {{ $editingId ? 'تحديث بيانات السجل' : 'إدخال بيانات جديدة' }}
                        </p>
                    </div>

                    <button type="button" class="gg-modal-close" wire:click="closeRecordModal">
                        <i class="fas fa-xmark"></i>
                    </button>

                </div>

                <form wire:submit.prevent="saveRecord">

                    <div class="gg-modal-body">

                        <div class="gg-details-grid">

                            @foreach (($config['main_fields'] ?? []) as $field)

                            @php
                            $key = $field['key'] ?? null;
                            $type = $field['type'] ?? 'text';

                            $options = $this->fieldOptions($field);

                            $inputType = in_array($type, [
                            'text',
                            'email',
                            'number',
                            'date',
                            'tel',
                            'url',
                            'time',
                            'datetime-local',
                            'password'
                            ], true) ? $type : 'text';

                            $uploadConfig = $field['upload'] ?? [];
                            $currentFile = $editingId
                            ? ($editingRecord[$key] ?? null)
                            : null;
                            @endphp

                            @if (
                            $key &&
                            array_key_exists($key, $form) &&
                            empty($field['virtual']) &&
                            empty($field['readonly']) &&
                            !$this->isTenantManagedField($key)
                            )

                            <div class="gg-detail-item">

                                <label class="gg-detail-item-label">

                                    <i class="{{ $field['icon'] ?? 'fas fa-pen' }}"></i>

                                    {{ $field['label'] ?? $key }}

                                    @if (!empty($field['required']))
                                    <span style="color:#DC2626">*</span>
                                    @endif

                                </label>

                                @if ($type === 'textarea')

                                <textarea class="gg-input" style="height:auto;min-height:90px;resize:vertical;"
                                    wire:model="form.{{ $key }}"
                                    placeholder="أدخل {{ $field['label'] ?? $key }}"></textarea>

                                @elseif ($type === 'select')

                                <select class="gg-select" wire:model="form.{{ $key }}">

                                    <option value="">اختر...</option>

                                    @foreach ($options as $option)

                                    @php
                                    $optionValue = $option['value'] ?? $option['id'] ?? '';
                                    $optionLabel = $option['label'] ?? $option['name'] ?? '';
                                    @endphp

                                    <option value="{{ $optionValue }}">
                                        {{ $optionLabel }}
                                    </option>

                                    @endforeach

                                </select>

                                @elseif ($type === 'checkbox')

                                <label style="display:flex;align-items:center;gap:8px;">

                                    <input type="checkbox" wire:model="form.{{ $key }}">

                                    {{ $field['label'] ?? $key }}

                                </label>

                                @elseif ($type === 'file')

                                @if ($currentFile)

                                <div class="gg-current-file"
                                    style="margin-bottom:12px;padding:12px;border:1px solid #E2E8F0;border-radius:10px;">

                                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">

                                        <i class="fas fa-paperclip"></i>

                                        <span>الملف الحالي</span>

                                    </div>

                                    <small style="display:block;color:#64748B;word-break:break-all;">
                                        {{ is_array($currentFile)
                                        ? ($currentFile['name'] ?? $currentFile['path'] ?? 'ملف مرفق')
                                        : basename($currentFile) }}
                                    </small>

                                </div>

                                @endif

                                <input type="file" class="gg-input" wire:model="mainUploads.{{ $key }}" accept="{{ !empty($uploadConfig['mimes'])
                                                ? '.' . implode(',.', $uploadConfig['mimes'])
                                                : '' }}">

                                <small style="display:block;color:#64748B;margin-top:6px;">
                                    {{ $editingId
                                    ? 'اختر ملفاً جديداً لاستبدال الملف الحالي، أو اترك الحقل فارغاً للاحتفاظ به.'
                                    : 'اختر الملف المراد رفعه.' }}
                                </small>

                                <div wire:loading wire:target="mainUploads.{{ $key }}"
                                    style="color:#0284C7;margin-top:6px;">
                                    <i class="fas fa-spinner fa-spin"></i>
                                    جارٍ تحميل الملف...
                                </div>

                                @error('mainUploads.'.$key)
                                <small style="color:#DC2626;display:block;margin-top:5px;">
                                    {{ $message }}
                                </small>
                                @enderror

                                @else

                                <input type="{{ $inputType }}" class="gg-input" wire:model="form.{{ $key }}"
                                    placeholder="أدخل {{ $field['label'] ?? $key }}">

                                @endif

                                @error('form.'.$key)

                                <small style="color:#DC2626;display:block;margin-top:5px;">
                                    {{ $message }}
                                </small>

                                @enderror

                            </div>

                            @endif

                            @endforeach

                        </div>

                    </div>

                    <div class="gg-modal-footer">

                        <button type="button" class="gg-btn gg-btn-secondary" wire:click="closeRecordModal">
                            إلغاء
                        </button>

                        <button type="submit" class="gg-btn gg-btn-primary" wire:loading.attr="disabled"
                            wire:target="saveRecord">

                            <span wire:loading.remove wire:target="saveRecord">
                                <i class="fas fa-save"></i>
                                {{ $editingId ? 'حفظ التعديلات' : 'حفظ البيانات' }}
                            </span>

                            <span wire:loading wire:target="saveRecord">
                                <i class="fas fa-spinner fa-spin"></i>
                                جارٍ الحفظ...
                            </span>

                        </button>

                    </div>

                </form>

            </div>

        </div>

        @endif


        {{-- Delete Modal --}}
        @if ($showDeleteModal && $pendingDeleteId)

        <div class="gg-overlay" wire:click.self="$set('showDeleteModal', false)">

            <div class="gg-modal small">

                <div class="gg-modal-header">

                    <div class="gg-modal-icon" style="background:linear-gradient(135deg,#DC2626,#EF4444);color:#fff;">

                        <i class="fas fa-trash"></i>

                    </div>

                    <div class="gg-modal-title">

                        <h2>تأكيد الحذف</h2>

                        <p>لا يمكن التراجع عن هذه العملية</p>

                    </div>

                    <button type="button" class="gg-modal-close" wire:click="$set('showDeleteModal', false)">

                        <i class="fas fa-xmark"></i>

                    </button>

                </div>

                <div class="gg-modal-body">

                    <div class="gg-confirm">

                        <div class="gg-confirm-icon danger">
                            <i class="fas fa-triangle-exclamation"></i>
                        </div>

                        <h3>هل أنت متأكد؟</h3>

                        <p>
                            سيتم حذف هذا السجل وفق إعدادات الحذف الخاصة بالكيان.
                        </p>

                    </div>

                </div>

                <div class="gg-modal-footer">

                    <button type="button" class="gg-btn gg-btn-secondary" wire:click="$set('showDeleteModal', false)">

                        إلغاء

                    </button>

                    <button type="button" class="gg-btn gg-btn-danger" wire:click="deleteRecord"
                        wire:loading.attr="disabled">

                        <i class="fas fa-trash"></i>

                        نعم، احذف

                    </button>

                </div>

            </div>

        </div>

        @endif

    </div>

    {{-- Toast --}}
    @if ($toastMessage)

    <div class="gg-toast {{ $toastType }} show" wire:key="grid-toast-{{ $componentId }}">

        <i class="fas {{ $toastType === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' }}"></i>

        <span>{{ $toastMessage }}</span>

        <button type="button" wire:click="dismissToast"
            style="background:none;border:0;color:inherit;margin-right:10px;">

            <i class="fas fa-xmark"></i>

        </button>

    </div>

    @endif

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('grid-refreshed', (e) => {
                const data = e.detail ?? e[0] ?? e;
                showGridToast(data.message || 'تمت العملية', 'success');
            });
            Livewire.on('grid-error', (e) => {
                const data = e.detail ?? e[0] ?? e;
                showGridToast(data.message || 'حدث خطأ', 'error');
            });
        });

        function showGridToast(msg, type) {
            const t = document.getElementById('ggToast');
            const m = document.getElementById('ggToastMsg');
            if (!t || !m) return;
            t.className = 'gg-toast ' + type;
            m.textContent = msg;
            const icon = t.querySelector('i');
            icon.className = type === 'success' ? 'fas fa-circle-check' : 'fas fa-circle-exclamation';
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 3200);
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const overlay = document.querySelector('.gg-overlay');
                if (overlay) {
                    const closeBtn = overlay.querySelector('.gg-modal-close');
                    if (closeBtn) closeBtn.click();
                }
            }
        });
    </script>
</div>