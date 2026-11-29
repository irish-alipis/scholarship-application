<style>
    :root {
        --ev-navy: #0B2A5B;
        --ev-navy-hover: #082047;
        --ev-surface-bg: #F4F7FB;
    }

    /* .main-content {
        background-color: var(--ev-surface-bg);
        padding:1px 20px 10px 20px;
    } */

    .page-title {
        font-weight: 700 !important;
    }

    .ev-stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.2;
    }

    .ev-card {
        background: #ffffff;
        border-radius: 0.75rem;
        border: 1px solid #e5ebf3;
        box-shadow: 0 2px 10px rgba(11, 42, 91, 0.05);
    }

    .ev-stat-card {
        background: #ffffff;
        border-radius: 0.75rem;
        border: 1px solid #e5ebf3;
        box-shadow: 0 2px 10px rgba(11, 42, 91, 0.05);
        padding: 1.25rem;
        height: 100%;
    }

    .ev-stat-icon {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 0.625rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.125rem;
    }

    .ev-btn-navy {
        background-color: var(--ev-navy);
        color: #ffffff;
        border: 1px solid transparent;
        border-radius: 0.5rem;
        padding: 0.45rem 0.95rem;
        font-size: 0.8125rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        transition: background-color 0.15s ease;
    }

    .ev-btn-navy:hover {
        background-color: var(--ev-navy-hover);
        color: #ffffff;
    }

    .ev-btn-outline {
        background-color: #ffffff;
        color: var(--ev-navy);
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
        padding: 0.45rem 0.95rem;
        font-size: 0.8125rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
    }

    .ev-btn-outline:hover {
        background-color: #f1f5f9;
        color: var(--ev-navy);
    }

    .ev-btn-action {
        min-width: 5.25rem;
    }

    .ev-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.22rem 0.65rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1.25;
        white-space: nowrap;
    }

    .ev-pill-green { background: #e6f6ec; color: #146c43; }
    .ev-pill-red { background: #fdecea; color: #a12a20; }
    .ev-pill-amber { background: #fff4db; color: #8a5a00; }
    .ev-pill-grey { background: #eceef2; color: #4b5563; }
    .ev-pill-navy { background: #e7eef9; color: #0B2A5B; }

    .ev-info-box {
        background: #eef4fc;
        border: 1px solid #c9dbf5;
        color: #0B2A5B;
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
    }

    .ev-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        padding: 0.65rem 0;
        border-bottom: 1px solid #eef2f7;
        font-size: 0.875rem;
    }

    .ev-row:last-child {
        border-bottom: 0;
    }

    .ev-row-label {
        color: #64748b;
        font-weight: 500;
        flex-shrink: 0;
    }

    .ev-row-value {
        color: #0f172a;
        font-weight: 600;
        text-align: right;
    }

    @media print {
        .app-header,
        .app-sidebar,
        .footer,
        .scrollToTop,
        .ev-no-print {
            display: none !important;
        }

        .content,
        .main-content {
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
        }

        .ev-card {
            box-shadow: none !important;
            border-color: #d1d5db !important;
        }
    }
</style>
