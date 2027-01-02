import React, { useEffect, useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';

const iconPaths = {
    menu: <><path d="M4 6h16M4 12h16M4 18h16" /></>,
    dashboard: <><rect x="3" y="3" width="8" height="8" rx="1.5" /><rect x="13" y="3" width="8" height="5" rx="1.5" /><rect x="13" y="10" width="8" height="11" rx="1.5" /><rect x="3" y="13" width="8" height="8" rx="1.5" /></>,
    stock: <><path d="m3 7 9-4 9 4-9 4-9-4Z" /><path d="M3 7v10l9 4 9-4V7M12 11v10" /></>,
    opname: <><path d="M9 4h6M9 2h6v4H9z" /><path d="M6 4H5a2 2 0 0 0-2 2v14h18V6a2 2 0 0 0-2-2h-1" /><path d="m8 13 2.5 2.5L16 10" /></>,
    orders: <><path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6" /><circle cx="10" cy="21" r="1" /><circle cx="18" cy="21" r="1" /></>,
    storage: <><path d="M3 21h18M4 4h16M5 4v17m14-17v17M9 8h2m2 0h2m-6 4h2m2 0h2m-6 4h2m2 0h2" /></>,
    document: <><path d="M13 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10z" /><path d="M13 3v7h7M8 14h8m-8 4h8" /></>,
    reports: <><path d="M4 19V5m0 14h17" /><path d="m7 15 4-4 3 2 6-7" /></>,
    history: <><path d="M3 12a9 9 0 1 0 3-6.7L3 8" /><path d="M3 3v5h5m4-1v5l3 2" /></>,
    logbook: <><path d="M5 3h14a2 2 0 0 1 2 2v16H7a3 3 0 0 1-3-3V5a2 2 0 0 1 1-2Z" /><path d="M4 18a3 3 0 0 1 3-3h14M8 7h8m-8 4h8" /></>,
    master: <><path d="M4 5h16M4 10h16M4 15h16M4 20h16" /><path d="M8 3v4m8-4v4m-8 5v4m8-4v4m-8 3v4m8-4v4" /></>,
    users: <><circle cx="9" cy="8" r="3" /><path d="M3 20a6 6 0 0 1 12 0m1-14a3 3 0 0 1 0 6m2 2a5 5 0 0 1 3 6" /></>,
    add: <><path d="M12 5v14M5 12h14" /></>,
    search: <><circle cx="11" cy="11" r="7" /><path d="m20 20-4-4" /></>,
    reset: <><path d="M3 12a9 9 0 1 0 2.6-6.4L3 8" /><path d="M3 3v5h5" /></>,
    chevron: <path d="m6 9 6 6 6-6" />,
    view: <><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" /><circle cx="12" cy="12" r="3" /></>,
    edit: <><path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z" /></>,
    disable: <><circle cx="12" cy="12" r="9" /><path d="m5.6 5.6 12.8 12.8" /></>,
    enable: <><circle cx="12" cy="12" r="9" /><path d="m8 12 2.5 2.5L16.5 9" /></>,
    delete: <><path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3" /></>,
    close: <path d="m6 6 12 12M18 6 6 18" />,
};

function Icon({ name, className = 'h-4 w-4' }) {
    return <svg className={className} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">{iconPaths[name]}</svg>;
}

function Button({ children, className = '', ...props }) {
    return <button className={`inline-flex min-h-10 items-center justify-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-blue-300 ${className}`} {...props}>{children}</button>;
}

function StatusBadge({ active }) {
    return <span className={`inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold ${active ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600'}`}>
        <span className={`h-1.5 w-1.5 rounded-full ${active ? 'bg-green-600' : 'bg-slate-400'}`} />{active ? 'Active' : 'Inactive'}
    </span>;
}

function MsdsBadge({ status }) {
    const styles = {
        ok: 'border-green-200 bg-green-50 text-green-800',
        review: 'border-amber-200 bg-amber-50 text-amber-800',
        missing: 'border-red-200 bg-red-50 text-red-700',
    };
    const labels = { ok: '✓ OK', review: 'Needs Review', missing: 'Missing' };
    return <span className={`inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold ${styles[status]}`}>{labels[status]}</span>;
}

function Modal({ title, onClose, children }) {
    useEffect(() => {
        const closeOnEscape = (event) => event.key === 'Escape' && onClose();
        window.addEventListener('keydown', closeOnEscape);
        return () => window.removeEventListener('keydown', closeOnEscape);
    }, [onClose]);

    return <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4" onMouseDown={(event) => event.target === event.currentTarget && onClose()}>
        <section role="dialog" aria-modal="true" aria-labelledby="modal-title" className="w-full max-w-md overflow-hidden rounded-[20px] border border-slate-100 bg-white shadow-2xl">
            <header className="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 id="modal-title" className="text-base font-semibold text-slate-900">{title}</h2>
                <button type="button" onClick={onClose} aria-label="Close dialog" className="rounded-full p-2 text-slate-500 hover:bg-slate-100"><Icon name="close" /></button>
            </header>
            {children}
        </section>
    </div>;
}

function ConfirmAction({ action, children, className, title }) {
    async function confirm(event) {
        event.preventDefault();
        const form = event.currentTarget;
        let confirmed;
        if (window.Swal) {
            const result = await window.Swal.fire({
                title,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2563EB',
                cancelButtonColor: '#64748B',
                confirmButtonText: 'Continue',
                customClass: { popup: 'rounded-[20px]' },
            });
            confirmed = result.isConfirmed;
        } else {
            confirmed = window.confirm(title);
        }
        if (confirmed) form.submit();
    }

    return <form action={action} method="POST" onSubmit={confirm}>
        <input type="hidden" name="_token" value={window.managementStockProps.csrfToken} />
        <input type="hidden" name="_method" value="PATCH" />
        {children}
    </form>;
}

function FilterCard({ props }) {
    return <section className="mb-6 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]">
        <form method="GET" action={props.urls.index}>
            <div className="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <label className="relative block">
                    <span className="sr-only">Search reagents</span>
                    <Icon name="search" className="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                    <input name="keyword" defaultValue={props.filters.keyword} placeholder="Search reagents" className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 pl-11 pr-4 text-sm text-slate-800 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" />
                </label>
                <PillSelect name="group_guid" value={props.filters.groupGuid} options={props.groups} placeholder="All Groups" />
                <PillSelect name="category_guid" value={props.filters.categoryGuid} options={props.categories} placeholder="All Categories" />
                <label className="relative block">
                    <span className="sr-only">Filter by status</span>
                    <select name="status" defaultValue={props.filters.status} className="h-11 w-full appearance-none rounded-full border border-slate-200 bg-slate-50 px-4 pr-10 text-sm text-slate-700 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100">
                        <option value="active">Active Only</option><option value="inactive">Inactive Only</option><option value="all">All Status</option>
                    </select>
                    <Icon name="chevron" className="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                </label>
            </div>
            <div className="mt-4 flex flex-wrap gap-3">
                <Button type="submit" className="bg-blue-600 text-white shadow-sm hover:bg-blue-700"><Icon name="search" />Apply Filter</Button>
                <a href={props.urls.index} className="inline-flex min-h-10 items-center justify-center gap-2 rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-200"><Icon name="reset" />Reset</a>
            </div>
        </form>
    </section>;
}

function PillSelect({ name, value, options, placeholder }) {
    return <label className="relative block">
        <span className="sr-only">{placeholder}</span>
        <select name={name} defaultValue={value} className="h-11 w-full appearance-none rounded-full border border-slate-200 bg-slate-50 px-4 pr-10 text-sm text-slate-700 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100">
            <option value="">{placeholder}</option>
            {options.map((option) => <option key={option.guid} value={option.guid}>{option.name}</option>)}
        </select>
        <Icon name="chevron" className="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
    </label>;
}

function DataTable({ props }) {
    const pager = props.pagination;
    const labels = (label) => label.replace('&laquo; Previous', 'Previous').replace('Next &raquo;', 'Next');

    return <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]">
        <div className="overflow-x-auto">
            <table className="w-full min-w-[920px] border-collapse text-left">
                <thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400">
                    {['Status', 'Catalog', 'Name', 'Brand', 'Stock', 'MSDS'].map((heading) => <th key={heading} className="px-5 py-4">{heading}</th>)}
                    <th className="px-5 py-4 text-right">Actions</th>
                </tr></thead>
                <tbody>
                    {props.reagents.length ? props.reagents.map((reagent) => <tr key={reagent.guid} className={`border-b border-slate-100 transition-colors last:border-0 hover:bg-slate-50/70 ${reagent.active ? '' : 'opacity-60'}`}>
                        <td className="whitespace-nowrap px-5 py-4"><StatusBadge active={reagent.active} /></td>
                        <td className="px-5 py-4 font-mono text-xs text-slate-500">{reagent.catalog || '—'}</td>
                        <td className="px-5 py-4 text-sm font-semibold text-slate-800">{reagent.name}</td>
                        <td className="px-5 py-4 text-sm text-slate-600">{reagent.brand || '—'}</td>
                        <td className="px-5 py-4 text-sm font-bold tabular-nums text-slate-800">{reagent.quantity}</td>
                        <td className="px-5 py-4"><MsdsBadge status={reagent.msdsStatus} /></td>
                        <td className="px-5 py-4"><div className="flex items-center justify-end gap-2">
                            <ConfirmAction action={reagent.urls.toggle} title={`${reagent.active ? 'Deactivate' : 'Activate'} this reagent?`}>
                                <Button type="submit" title={reagent.active ? 'Deactivate reagent' : 'Activate reagent'} aria-label={reagent.active ? 'Deactivate reagent' : 'Activate reagent'} className="h-8 min-h-8 w-8 bg-amber-100 p-0 text-amber-800 hover:bg-amber-200"><Icon name={reagent.active ? 'disable' : 'enable'} /></Button>
                            </ConfirmAction>
                            <a href={reagent.urls.view} className="inline-flex h-8 items-center gap-1.5 rounded-full bg-blue-100 px-3 text-xs font-semibold text-blue-800 hover:bg-blue-200"><Icon name="view" className="h-3.5 w-3.5" />View</a>
                            <a href={reagent.urls.edit} className="inline-flex h-8 items-center gap-1.5 rounded-full bg-indigo-100 px-3 text-xs font-semibold text-indigo-800 hover:bg-indigo-200"><Icon name="edit" className="h-3.5 w-3.5" />Edit</a>
                            <a href={reagent.urls.stock} className="inline-flex h-8 items-center gap-1.5 rounded-full bg-green-100 px-3 text-xs font-semibold text-green-800 hover:bg-green-200"><Icon name="add" className="h-3.5 w-3.5" />Stock</a>
                            <form action={reagent.urls.delete} method="POST" onSubmit={async (event) => {
                                event.preventDefault();
                                const form = event.currentTarget;
                                const result = window.Swal ? await window.Swal.fire({ title: 'Delete reagent?', text: 'This action cannot be undone.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#DC2626', customClass: { popup: 'rounded-[20px]' } }) : { isConfirmed: window.confirm('Delete this reagent?') };
                                if (result.isConfirmed) form.submit();
                            }}>
                                <input type="hidden" name="_token" value={props.csrfToken} />
                                <Button type="submit" title="Delete reagent" aria-label="Delete reagent" className="h-8 min-h-8 w-8 bg-red-100 p-0 text-red-700 hover:bg-red-200"><Icon name="delete" className="h-3.5 w-3.5" /></Button>
                            </form>
                        </div></td>
                    </tr>) : <tr><td colSpan="7" className="px-5 py-16 text-center">
                        <p className="text-sm font-semibold text-slate-600">No reagents found</p><p className="mt-1 text-sm text-slate-400">Try adjusting your filters or add a new reagent.</p>
                    </td></tr>}
                </tbody>
            </table>
        </div>
        {pager.total > 0 && <footer className="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 px-5 py-4">
            <p className="text-sm text-slate-500">Showing <span className="font-semibold tabular-nums text-slate-700">{pager.from}–{pager.to}</span> of <span className="font-semibold tabular-nums text-slate-700">{pager.total}</span></p>
            {pager.links.length > 3 && <nav aria-label="Pagination" className="flex items-center gap-1">
                {pager.links.map((link, index) => <a key={`${link.label}-${index}`} href={link.url || undefined} aria-current={link.active ? 'page' : undefined} className={`inline-flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-sm ${link.active ? 'bg-blue-600 font-semibold text-white' : link.url ? 'text-slate-600 hover:bg-slate-100' : 'cursor-not-allowed text-slate-300'}`}>{labels(link.label)}</a>)}
            </nav>}
        </footer>}
    </section>;
}

function NameModal({ kind, props, onClose }) {
    const group = kind === 'group';
    const title = group ? 'Add Group' : 'Add Category';
    const url = group ? props.urls.groupStore : props.urls.categoryStore;
    const accent = group ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-purple-600 hover:bg-purple-700';
    return <Modal title={title} onClose={onClose}>
        <form action={url} method="POST" className="p-6">
            <input type="hidden" name="_token" value={props.csrfToken} />
            <input type="hidden" name="form_type" value={kind} />
            <label htmlFor={`${kind}-name`} className="mb-2 block text-sm font-semibold text-slate-700">{group ? 'Group' : 'Category'} Name <span className="text-red-600">*</span></label>
            <input id={`${kind}-name`} name="name" type="text" required maxLength="100" defaultValue={props.oldName} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm text-slate-800 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" />
            {props.validationError && <p className="mt-2 text-sm text-red-600">{props.validationError}</p>}
            <div className="mt-6 flex justify-end gap-2">
                <Button type="button" onClick={onClose} className="bg-slate-100 text-slate-700 hover:bg-slate-200">Cancel</Button>
                <Button type="submit" className={`${accent} text-white`}>Save {group ? 'Group' : 'Category'}</Button>
            </div>
        </form>
    </Modal>;
}

function InventoryPage({ props }) {
    const [modal, setModal] = useState(props.validationError ? (props.oldFormType || 'group') : null);
    const closeModal = () => setModal(null);

    return <div className="min-h-full bg-[#F8FAFC] p-4 font-sans text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif' }}>
        <header className="mb-6 flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div><h2 className="text-2xl font-bold text-slate-900">Reagent Inventory</h2><p className="mt-1 text-[13px] text-slate-500">Manage stock, track movements, and organize reagents.</p></div>
            <div className="flex flex-wrap gap-2.5">
                <Button type="button" onClick={() => setModal('group')} className="bg-indigo-600 text-white shadow-sm hover:bg-indigo-700"><Icon name="add" />Group</Button>
                <Button type="button" onClick={() => setModal('category')} className="bg-purple-600 text-white shadow-sm hover:bg-purple-700"><Icon name="add" />Category</Button>
                <a href={props.urls.stockIn} className="inline-flex min-h-10 items-center justify-center gap-2 rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700"><Icon name="add" />Stock In</a>
                <a href={props.urls.stockOut} className="inline-flex min-h-10 items-center justify-center gap-2 rounded-full bg-amber-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-700"><span aria-hidden="true">−</span>Stock Out</a>
            </div>
        </header>
        <FilterCard props={props} />
        <DataTable props={props} />
        {modal && <NameModal kind={modal} props={props} onClose={closeModal} />}
    </div>;
}

function Sidebar({ navigation, expanded, onNavigate, mobile = false }) {
    const wide = expanded || mobile;
    return <aside className={`flex h-full flex-col bg-[#0F172A] text-slate-300 ${mobile ? 'w-60' : wide ? 'w-60' : 'w-[68px]'}`}>
        <a href={navigation[0]?.url || '/'} title="Rhinedottir" className={`flex h-16 shrink-0 items-center border-b border-white/10 ${wide ? 'gap-3 px-5' : 'justify-center px-2'}`}>
            <span className="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-sm font-bold text-white">R</span>
            {wide && <span className="text-sm font-semibold tracking-wide text-white">Rhinedottir</span>}
        </a>
        <nav aria-label="Main navigation" className="flex-1 space-y-1 overflow-y-auto px-2 py-4">
            {navigation.map((item) => <a key={item.label} href={item.url} title={!wide ? item.label : undefined} aria-label={item.label} onClick={onNavigate} className={`flex h-11 items-center rounded-lg transition-colors ${wide ? 'gap-3 px-3' : 'justify-center px-2'} ${item.active ? 'bg-white/10 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white'}`}>
                <Icon name={item.icon} className="h-5 w-5 shrink-0" />
                {wide && <span className="truncate text-sm font-medium">{item.label}</span>}
            </a>)}
        </nav>
    </aside>;
}

function Header({ props, onMenuToggle }) {
    const initials = props.user.name.trim().split(/\s+/).slice(0, 2).map((part) => part[0]).join('').toUpperCase();
    return <header className="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between border-b border-slate-100 bg-white px-4 sm:px-6">
        <div className="flex min-w-0 items-center gap-3">
            <button type="button" onClick={onMenuToggle} aria-label="Toggle navigation" className="inline-flex h-9 w-9 items-center justify-center rounded-full text-slate-600 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-300"><Icon name="menu" className="h-5 w-5" /></button>
            <h1 className="truncate text-base font-semibold text-slate-900">{props.pageTitle || 'Management Stock'}</h1>
        </div>
        <details className="relative">
            <summary className="flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-full bg-orange-600 text-xs font-bold text-white shadow-sm [&::-webkit-details-marker]:hidden">{initials}</summary>
            <div className="absolute right-0 z-50 mt-3 w-64 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
                <div className="border-b border-slate-100 px-4 py-3"><p className="truncate text-sm font-semibold text-slate-900">{props.user.name}</p><p className="truncate text-xs text-slate-500">{props.user.email}</p></div>
                <a href={props.user.profileUrl} className="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">Profile Settings</a>
                {props.user.settingsUrl && <a href={props.user.settingsUrl} className="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">System Settings</a>}
                <form action={props.urls.logout} method="POST" className="border-t border-slate-100 p-2">
                    <input type="hidden" name="_token" value={props.csrfToken} />
                    <Button type="submit" className="w-full justify-start text-red-700 hover:bg-red-50">Sign out</Button>
                </form>
            </div>
        </details>
    </header>;
}

function AppShell({ props, children }) {
    const [expanded, setExpanded] = useState(() => localStorage.getItem('sidebar_expanded') === 'true');
    const [mobileOpen, setMobileOpen] = useState(false);

    useEffect(() => {
        localStorage.setItem('sidebar_expanded', expanded ? 'true' : 'false');
    }, [expanded]);

    function toggleNavigation() {
        if (window.matchMedia('(min-width: 1024px)').matches) {
            setExpanded((value) => !value);
        } else {
            setMobileOpen((value) => !value);
        }
    }

    return <div className="flex min-h-screen bg-[#F8FAFC]">
        <div className="sticky top-0 hidden h-screen shrink-0 transition-[width] duration-300 lg:block" style={{ width: expanded ? 240 : 68 }}>
            <Sidebar navigation={props.navigation} expanded={expanded} />
        </div>
        <div className="flex min-w-0 flex-1 flex-col">
            <Header props={props} onMenuToggle={toggleNavigation} />
            <main className="min-w-0 flex-1">{children}</main>
        </div>
        {mobileOpen && <div className="fixed inset-0 z-40 flex lg:hidden">
            <button type="button" aria-label="Close navigation" onClick={() => setMobileOpen(false)} className="absolute inset-0 bg-slate-950/40" />
            <Sidebar navigation={props.navigation} expanded onNavigate={() => setMobileOpen(false)} mobile />
        </div>}
    </div>;
}

function FieldError({ errors, name }) {
    return errors[name]?.length ? <p className="mt-2 text-sm text-red-600">{errors[name][0]}</p> : null;
}

function StockAddPage({ props }) {
    const { reagent, old, errors } = props;
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif' }}>
        <header className="mb-6"><h2 className="text-2xl font-bold text-slate-900">Add Stock Reagent</h2><p className="mt-1 text-[13px] text-slate-500">Record a new batch, quantity, expiry date, and Certificate of Analysis.</p></header>
        {Object.keys(errors).length > 0 && <section role="alert" className="mb-5 rounded-[20px] border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <h3 className="font-semibold">Please correct the following errors</h3>
            <ul className="mt-2 list-inside list-disc">{Object.values(errors).flat().map((message, index) => <li key={`${message}-${index}`}>{message}</li>)}</ul>
        </section>}
        <form action={props.urls.submit} method="POST" encType="multipart/form-data" className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]">
            <input type="hidden" name="_token" value={props.csrfToken} />
            <div className="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 xl:grid-cols-3 sm:p-6">
                <StockReadonlyField label="Catalog Number" name="noCatalog" value={reagent.catalog} />
                <StockReadonlyField label="Reagent Name" value={reagent.name} />
                <StockReadonlyField label="Brand" value={reagent.brand} />
                <StockInput label="Batch Number" name="batch" value={old.batch} required placeholder="e.g. B2024001" error={errors.batch?.[0]} />
                <StockInput label="Quantity" name="quantity" type="number" min="1" value={old.quantity} required error={errors.quantity?.[0]} />
                <StockInput label="Expiry Date" name="expiredDate" type="date" value={old.expiredDate} required error={errors.expiredDate?.[0]} />
                <label className="block sm:col-span-2 xl:col-span-3">
                    <span className="mb-2 block text-sm font-semibold text-slate-700">COA File (PDF) <span className="text-red-600">*</span></span>
                    <input type="file" name="coa" accept="application/pdf,.pdf" required className="block min-h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 file:mr-3 file:rounded-full file:border-0 file:bg-blue-100 file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-blue-800 hover:file:bg-blue-200" />
                    <span className="mt-2 block text-xs text-slate-500">Upload the Certificate of Analysis as a PDF.</span>
                    <FieldError errors={errors} name="coa" />
                </label>
                <label className="block sm:col-span-2 xl:col-span-3">
                    <span className="mb-2 block text-sm font-semibold text-slate-700">Notes</span>
                    <textarea name="note" rows="3" defaultValue={old.note} placeholder="Optional remarks about this stock entry" className="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" />
                    <FieldError errors={errors} name="note" />
                </label>
            </div>
            <footer className="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
                <a href={props.urls.cancel} className="inline-flex min-h-10 items-center justify-center rounded-full bg-slate-200 px-5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-300">Cancel</a>
                <Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Save Stock Entry</Button>
            </footer>
        </form>
    </div>;
}

function StockReadonlyField({ label, name, value }) {
    return <label className="block">
        <span className="mb-2 block text-sm font-semibold text-slate-700">{label}</span>
        <input type="text" name={name} value={value} readOnly className="h-11 w-full rounded-full border border-slate-200 bg-slate-100 px-4 text-sm text-slate-500" />
    </label>;
}

function StockInput({ label, name, type = 'text', value, required, min, placeholder, error }) {
    return <label className="block">
        <span className="mb-2 block text-sm font-semibold text-slate-700">{label}{required && <span className="text-red-600"> *</span>}</span>
        <input type={type} name={name} defaultValue={value} required={required} min={min} placeholder={placeholder} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm text-slate-800 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" />
        {error && <p className="mt-2 text-sm text-red-600">{error}</p>}
    </label>;
}

function StockHistoryPage({ props }) {
    const incoming = props.direction === 'in';
    const quantityFormatter = new Intl.NumberFormat('id-ID');
    const pagination = props.pagination;
    const pageLabel = (label) => label.replace('&laquo; Previous', 'Previous').replace('Next &raquo;', 'Next');
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif' }}>
        <header className="mb-6"><h2 className="text-2xl font-bold text-slate-900">{incoming ? 'Reagent Received' : 'Reagent Usage'}</h2><p className="mt-1 text-[13px] text-slate-500">{incoming ? 'Track incoming reagent movements and deliveries.' : 'Track outgoing reagent movements and analyst assignments.'}</p></header>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]">
            {props.groups.length ? props.groups.map((group) => <div key={group.date} className="border-b border-slate-100 p-5 last:border-0 sm:p-6">
                <h3 className="mb-4 flex items-center gap-3 text-sm font-semibold text-slate-700"><span className={`h-2 w-2 rounded-full ${incoming ? 'bg-emerald-500' : 'bg-red-500'}`} />{new Intl.DateTimeFormat('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }).format(new Date(`${group.date}T00:00:00`))}<span className="h-px flex-1 bg-slate-100" /></h3>
                <div className="space-y-2">
                    {group.items.map((item, index) => {
                        const content = <div className="flex flex-col gap-4 rounded-xl border border-slate-100 px-4 py-4 transition-colors hover:border-slate-200 hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between" key={`${item.catalog}-${item.batch}-${index}`}>
                            <div className={`grid flex-1 grid-cols-2 gap-3 ${incoming ? 'sm:grid-cols-3' : 'sm:grid-cols-4'}`}>
                                {!incoming && <HistoryCell label="Reagent" value={item.name} />}
                                <HistoryCell label="Catalog No." value={item.catalog} />
                                {incoming && <HistoryCell label="Reagent" value={item.name} />}
                                <HistoryCell label="Batch" value={item.batch} />
                                {!incoming && <HistoryCell label="Analyst" value={item.analyst} />}
                            </div>
                            <div className="flex shrink-0 items-center gap-3 sm:justify-end">
                                <span className={`rounded-full px-3 py-1 text-xs font-semibold tabular-nums ${incoming ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`}>{incoming ? '+' : '-'}{quantityFormatter.format(item.quantity)}</span>
                                {incoming && <span className="text-xs tabular-nums text-slate-500">{item.time}</span>}
                            </div>
                        </div>;
                        return item.url ? <a href={item.url} key={`${item.catalog}-${item.batch}-${index}`} className="block">{content}</a> : <div key={`${item.catalog}-${item.batch}-${index}`}>{content}</div>;
                    })}
                </div>
            </div>) : <div className="px-6 py-16 text-center"><p className="text-sm font-semibold text-slate-700">No records found</p><p className="mt-1 text-sm text-slate-500">Movement history will appear here when stock is recorded.</p></div>}
            {pagination.total > 0 && <footer className="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 px-5 py-4">
                <p className="text-sm text-slate-500">Showing <strong className="tabular-nums text-slate-700">{pagination.from}–{pagination.to}</strong> of <strong className="tabular-nums text-slate-700">{pagination.total}</strong></p>
                {pagination.links.length > 3 && <nav aria-label="Pagination" className="flex items-center gap-1">{pagination.links.map((link, index) => <a key={`${link.label}-${index}`} href={link.url || undefined} aria-current={link.active ? 'page' : undefined} className={`inline-flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-sm ${link.active ? 'bg-blue-600 font-semibold text-white' : link.url ? 'text-slate-600 hover:bg-slate-100' : 'text-slate-300'}`}>{pageLabel(link.label)}</a>)}</nav>}
            </footer>}
        </section>
    </div>;
}

function HistoryCell({ label, value }) {
    return <div className="min-w-0"><p className="text-[11px] uppercase tracking-wide text-slate-400">{label}</p><p className="truncate text-sm font-medium text-slate-800">{value || '—'}</p></div>;
}

function OrderListPage({ props }) {
    const formatNumber = (value) => new Intl.NumberFormat('id-ID').format(Number(value || 0));
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Order Management</h2><p className="mt-1 text-[13px] text-slate-500">Monitor stock recommendations and manage purchase orders.</p></div><div className="flex gap-2"><a href={props.urls.existing} className="inline-flex min-h-10 items-center rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Existing Order</a><a href={props.urls.new} className="inline-flex min-h-10 items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"><Icon name="add" />New Order</a></div></header>
        <section className="mb-5 overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><header className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4"><div><h3 className="text-base font-semibold text-slate-900">Recommended to Order</h3><p className="mt-1 text-xs text-slate-500">Low stock or batches approaching expiry.</p></div><span className="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">{props.recommendations.length} items</span></header>
            {props.recommendations.length ? <div className="overflow-x-auto"><table className="w-full min-w-[700px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400">{['Catalog', 'Reagent', 'Stock / Buffer', 'Reason'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}<th className="px-5 py-3 text-right">Action</th></tr></thead><tbody>{props.recommendations.map((item) => <tr key={item.catalog} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="px-5 py-4 font-mono text-xs text-slate-600">{item.catalog}</td><td className="px-5 py-4"><p className="text-sm font-semibold text-slate-800">{item.name}</p><p className="mt-1 text-xs text-slate-500">{item.brand} · {item.packSize}</p></td><td className="px-5 py-4"><span className={`rounded-full px-3 py-1 text-xs font-semibold tabular-nums ${item.stock === 0 ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800'}`}>{formatNumber(item.stock)} / {formatNumber(item.buffer)}</span></td><td className="px-5 py-4 text-sm text-slate-600">{item.reason}</td><td className="px-5 py-4 text-right"><a href={item.url} className="rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-800 hover:bg-blue-200">Order Now</a></td></tr>)}</tbody></table></div> : <div className="px-5 py-10 text-center"><p className="text-sm font-semibold text-green-800">Stock levels are healthy</p><p className="mt-1 text-sm text-slate-500">No items currently require reordering.</p></div>}
        </section>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><header className="flex items-center justify-between border-b border-slate-100 px-5 py-4"><h3 className="text-base font-semibold text-slate-900">Order History</h3><span className="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">{props.orders.length} total</span></header><div className="overflow-x-auto"><table className="w-full min-w-[680px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400">{['Catalog', 'Name', 'Quantity', 'Status', 'Date'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}<th className="px-5 py-3 text-right">Actions</th></tr></thead><tbody>{props.orders.length ? props.orders.map((order) => <tr key={order.guid} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="px-5 py-4 font-mono text-xs text-slate-600">{order.catalog}</td><td className="px-5 py-4 text-sm font-semibold text-slate-800">{order.name}</td><td className="px-5 py-4 text-sm tabular-nums text-slate-700">{formatNumber(order.quantity)}</td><td className="px-5 py-4"><span className={`rounded-full px-3 py-1 text-xs font-semibold ${order.status === 0 ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800'}`}>{order.status === 0 ? 'Pending' : 'Done'}</span></td><td className="px-5 py-4 text-sm text-slate-500">{order.date}</td><td className="px-5 py-4"><div className="flex justify-end gap-2"><a href={order.viewUrl} className="rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-800">View</a><form action={order.deleteUrl} method="POST" onSubmit={(event) => { if (!window.confirm('Delete this order?')) event.preventDefault(); }}><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="_method" value="DELETE" /><button type="submit" className="rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-800">Delete</button></form></div></td></tr>) : <tr><td colSpan="6" className="px-5 py-12 text-center text-sm text-slate-500">No orders found.</td></tr>}</tbody></table></div></section>
    </div>;
}

function LogbookListPage({ props }) {
    const page = props.pagination;
    const labelForPage = (label) => label.replace('&laquo; Previous', 'Previous').replace('Next &raquo;', 'Next');
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6 flex flex-wrap items-end justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Reagent Logbook</h2><p className="mt-1 text-[13px] text-slate-500">Find a reagent to review usage history or record an allocation.</p></div><form action={props.urls.index} method="GET" className="flex w-full max-w-lg gap-2"><label className="relative min-w-0 flex-1"><span className="sr-only">Search reagent</span><Icon name="search" className="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" /><input type="search" name="keyword" defaultValue={props.keyword} placeholder="Search catalog, reagent, or brand" className="h-11 w-full rounded-full border border-slate-200 bg-white pl-11 pr-4 text-sm outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100" /></label><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Search</Button></form></header>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="overflow-x-auto"><table className="w-full min-w-[720px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400">{['No.', 'Catalog', 'Name', 'Brand', 'Stock'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}<th className="px-5 py-3">Actions</th></tr></thead><tbody>{props.reagents.length ? props.reagents.map((item) => <tr key={item.guid} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="px-5 py-4 text-sm tabular-nums text-slate-400">{item.number}</td><td className="px-5 py-4 font-mono text-xs text-slate-600">{item.catalog}</td><td className="px-5 py-4 text-sm font-semibold text-slate-800">{item.name}</td><td className="px-5 py-4 text-sm text-slate-600">{item.brand}</td><td className="px-5 py-4"><span className={`rounded-full px-3 py-1 text-xs font-semibold tabular-nums ${item.quantity > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`}>{item.quantity}</span></td><td className="px-5 py-4"><div className="flex flex-wrap gap-2"><a href={item.historyUrl} className="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">History</a>{item.hasMsds && <a href={item.msdsUrl} target="_blank" rel="noreferrer" className="rounded-full bg-green-100 px-3 py-1.5 text-xs font-semibold text-green-800">MSDS</a>}<a href={item.takeUrl} className="rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-800">Take</a></div></td></tr>) : <tr><td colSpan="6" className="px-5 py-12 text-center text-sm text-slate-500">No reagents found. Try adjusting your search.</td></tr>}</tbody></table></div>
            {page.total > 0 && <footer className="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 px-5 py-4"><p className="text-sm text-slate-500">Showing <strong className="tabular-nums text-slate-700">{page.from}–{page.to}</strong> of <strong className="tabular-nums text-slate-700">{page.total}</strong></p>{page.links.length > 3 && <nav aria-label="Pagination" className="flex items-center gap-1">{page.links.map((link, index) => <a key={`${link.label}-${index}`} href={link.url || undefined} className={`inline-flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-sm ${link.active ? 'bg-blue-600 font-semibold text-white' : link.url ? 'text-slate-600 hover:bg-slate-100' : 'text-slate-300'}`}>{labelForPage(link.label)}</a>)}</nav>}</footer>}
        </section>
    </div>;
}

function ReagentDetailPage({ props }) {
    const { reagent, pagination } = props;
    const formatNumber = (value) => new Intl.NumberFormat('id-ID').format(Number(value || 0));
    const pageLabel = (label) => label.replace('&laquo; Previous', 'Previous').replace('Next &raquo;', 'Next');
    const signalStyle = reagent.signalWord === 'Danger' ? 'bg-red-100 text-red-800' : reagent.signalWord === 'Warning' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700';
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Reagent Details</h2><p className="mt-1 text-[13px] text-slate-500">Specifications, hazard information, and stock movement history.</p></div><div className="flex flex-wrap gap-2">
            <form action={props.urls.toggle} method="POST" onSubmit={(event) => { if (!window.confirm(`${reagent.active ? 'Deactivate' : 'Activate'} this reagent?`)) event.preventDefault(); }}><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="_method" value="PATCH" /><Button type="submit" className={reagent.active ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-green-100 text-green-800 hover:bg-green-200'}>{reagent.active ? 'Deactivate' : 'Activate'}</Button></form>
            <a href={props.urls.back} className="inline-flex min-h-10 items-center justify-center rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Back</a><a href={props.urls.edit} className="inline-flex min-h-10 items-center justify-center rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Edit Data</a>
        </div></header>
        {props.latestReview?.needsReview && <section className="mb-5 flex flex-wrap items-center justify-between gap-4 rounded-[20px] border border-amber-200 bg-amber-50 p-4"><div><h3 className="text-sm font-bold text-amber-900">MSDS annual review required</h3><p className="mt-1 text-xs text-amber-800">Latest version {props.latestReview.version || 'without version'}{props.latestReview.revisionDate ? `, revised ${props.latestReview.revisionDate}` : ''}. Review or upload an updated document.</p></div><a href={props.urls.edit} className="inline-flex min-h-9 items-center rounded-full bg-amber-600 px-4 py-2 text-xs font-semibold text-white">Review / Update MSDS</a></section>}
        <div className="grid grid-cols-1 gap-5 xl:grid-cols-3">
            <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] xl:col-span-2"><header className="flex items-center justify-between border-b border-slate-100 px-5 py-4"><h3 className="text-base font-semibold text-slate-900">General Information</h3><StatusBadge active={reagent.active} /></header><dl className="divide-y divide-slate-100">{[
                ['Catalog Number', reagent.catalog], ['Reagent Name', reagent.name], ['Brand', reagent.brand], ['Pack Size', reagent.packSize], ['Buffer Stock', reagent.buffer == null ? '—' : formatNumber(reagent.buffer)], ['Group', reagent.group || '—'], ['Category', reagent.category || '—'], ['Price', `Rp ${formatNumber(reagent.price)}`], ['Storage Location', reagent.storage || 'Not assigned'], ['Recommended Storage', reagent.recommendedStorage || '—'], ['Current Stock', formatNumber(reagent.quantity)],
            ].map(([label, value]) => <div key={label} className="grid grid-cols-1 gap-1 px-5 py-3 sm:grid-cols-3 sm:gap-2"><dt className="text-sm text-slate-500">{label}</dt><dd className="text-sm font-medium tabular-nums text-slate-800 sm:col-span-2">{value}</dd></div>)}</dl></section>
            <section className="rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><h3 className="text-base font-semibold text-slate-900">Hazard & Safety</h3><div className="mt-4"><p className="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">GHS Signal Word</p>{reagent.signalWord ? <span className={`rounded-full px-3 py-1 text-sm font-semibold ${signalStyle}`}>{reagent.signalWord}</span> : <span className="text-sm italic text-slate-400">Not specified</span>}</div>
                <div className="mt-5"><div className="mb-3 flex items-center justify-between"><h4 className="text-sm font-semibold text-slate-700">MSDS Documents</h4><span className="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-800">{props.documents.length} version(s)</span></div>{props.documents.length ? <div className="space-y-2">{props.documents.map((doc) => <div key={doc.id} className={`rounded-xl border p-3 ${doc.latest && doc.needsReview ? 'border-amber-200 bg-amber-50' : doc.latest ? 'border-green-200 bg-green-50' : 'border-slate-100 bg-slate-50'}`}><div className="flex items-start justify-between gap-2"><div className="min-w-0"><p className="truncate text-xs font-semibold text-slate-800">{doc.name}</p><p className="mt-1 text-[11px] text-slate-500">{[doc.version, doc.revisionDate].filter(Boolean).join(' · ') || 'No version details'}</p></div>{doc.latest && <span className={`shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold ${doc.needsReview ? 'bg-amber-600 text-white' : 'bg-green-600 text-white'}`}>{doc.needsReview ? 'REVIEW' : 'LATEST'}</span>}</div>{doc.latest && doc.needsReview && <p className="mt-2 text-[11px] text-amber-800">Revised {doc.yearsSinceRevision} years ago. Review required.</p>}{!doc.needsReview && doc.latest && doc.reviewStatus === 'no_update' && doc.reviewedAt && <p className="mt-2 text-[11px] text-blue-800">Review confirmed {doc.reviewedAt}{doc.reviewNote ? `: ${doc.reviewNote}` : ''}</p>}<a href={doc.viewUrl} target="_blank" rel="noreferrer" className="mt-2 inline-flex min-h-7 items-center rounded-full bg-white px-3 text-xs font-semibold text-blue-700 ring-1 ring-blue-100 hover:bg-blue-50">View PDF</a></div>)}</div> : <p className="rounded-xl border border-dashed border-slate-200 bg-slate-50 p-4 text-center text-xs text-slate-500">No MSDS documents. <a href={props.urls.edit} className="font-semibold text-blue-700">Upload one</a></p>}</div>
                <div className="mt-5 border-t border-slate-100 pt-4"><h4 className="mb-3 text-sm font-semibold text-slate-700">Hazard Symbols</h4>{reagent.hazards.length ? <div className="grid grid-cols-3 gap-2">{reagent.hazards.map((hazard) => <div key={hazard} className="flex flex-col items-center gap-1 rounded-xl bg-slate-50 p-2"><img src={props.hazardImages[hazard]} alt="" className="h-9 w-9 object-contain" /><span className="text-center text-[10px] font-medium text-slate-600">{hazard}</span></div>)}</div> : <p className="text-sm italic text-slate-400">No hazard symbols assigned</p>}</div>
            </section>
        </div>
        <section className="mt-5 overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><header className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4"><div className="flex items-center gap-3"><h3 className="text-base font-semibold text-slate-900">Stock Batches</h3><span className="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Total: {pagination.total}</span></div><a href={props.urls.addStock} className="inline-flex min-h-9 items-center gap-2 rounded-full bg-green-600 px-4 py-2 text-xs font-semibold text-white hover:bg-green-700"><Icon name="add" />Add Stock</a></header>
            <div className="overflow-x-auto"><table className="w-full min-w-[720px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400">{['Date', 'Batch', 'Quantity', 'Expiry Date'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}<th className="px-5 py-3 text-right">Actions</th></tr></thead><tbody>{props.batches.length ? props.batches.map((batch) => <tr key={batch.guid} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="px-5 py-4 text-sm text-slate-700">{batch.date}</td><td className="px-5 py-4 text-sm font-medium text-slate-800">{batch.batch}</td><td className="px-5 py-4 text-sm font-semibold tabular-nums text-green-700">{formatNumber(batch.quantity)}</td><td className="px-5 py-4"><span className={`rounded-full px-3 py-1 text-xs font-semibold ${batch.expired ? 'bg-red-100 text-red-800' : batch.daysUntilExpired <= 30 ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800'}`}>{batch.expiredDate || '—'}{batch.expired ? ' · Expired' : batch.daysUntilExpired <= 30 ? ' · Soon' : ''}</span></td><td className="px-5 py-4"><div className="flex justify-end gap-2">{batch.coaUrl && <a href={batch.coaUrl} target="_blank" rel="noreferrer" className="rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-800">COA</a>}<a href={batch.labelUrl} target="_blank" rel="noreferrer" className="rounded-full bg-indigo-100 px-3 py-1.5 text-xs font-semibold text-indigo-800">Print Label</a><form action={batch.deleteUrl} method="POST" onSubmit={(event) => { if (!window.confirm('Delete this stock batch?')) event.preventDefault(); }}><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="_method" value="DELETE" /><button type="submit" className="rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-800">Delete</button></form></div></td></tr>) : <tr><td colSpan="5" className="px-5 py-12 text-center text-sm text-slate-500">No stock batches recorded.</td></tr>}</tbody></table></div>
            {pagination.total > 0 && <footer className="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 px-5 py-4"><p className="text-sm text-slate-500">Showing <strong className="tabular-nums text-slate-700">{pagination.from}–{pagination.to}</strong> of <strong className="tabular-nums text-slate-700">{pagination.total}</strong></p>{pagination.links.length > 3 && <nav aria-label="Pagination" className="flex items-center gap-1">{pagination.links.map((link, index) => <a key={`${link.label}-${index}`} href={link.url || undefined} className={`inline-flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-sm ${link.active ? 'bg-blue-600 font-semibold text-white' : link.url ? 'text-slate-600 hover:bg-slate-100' : 'text-slate-300'}`}>{pageLabel(link.label)}</a>)}</nav>}</footer>}
        </section>
        {props.monthlyHistory.length > 0 && <section className="mt-5 overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><header className="border-b border-slate-100 px-5 py-4"><h3 className="text-base font-semibold text-slate-900">Stock History (Monthly)</h3></header><div className="overflow-x-auto"><table className="w-full min-w-[500px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400">{['Month/Year', 'In', 'Out', 'Remaining'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}</tr></thead><tbody>{props.monthlyHistory.map((item, index) => <tr key={`${item.year}-${item.month}-${index}`} className="border-b border-slate-100 last:border-0"><td className="px-5 py-3 text-sm font-medium text-slate-800">{item.month}/{item.year}</td><td className="px-5 py-3 text-sm tabular-nums text-green-700">+{formatNumber(item.in)}</td><td className="px-5 py-3 text-sm tabular-nums text-red-700">-{formatNumber(item.out)}</td><td className="px-5 py-3 text-sm font-semibold tabular-nums text-slate-800">{formatNumber(item.remaining)}</td></tr>)}</tbody></table></div></section>}
    </div>;
}

const hazardPriority = ['Explosive', 'Flammable', 'Toxic', 'Corrosive', 'Oxidising', 'Carcinogen', 'Environment', 'Irritant'];
const storageRecommendations = {
    liquid: {
        Flammable: 'Flammable Liquid Cabinet - Lemari Tahan Api (NFPA Class I/II)',
        Corrosive: 'Corrosive Liquid Cabinet - Rak Plastik/PP Tahan Asam-Basa',
        Toxic: 'Poison Liquid Storage - Lemari Terkunci + Ventilasi',
        Oxidising: 'Oxidizer Liquid Storage - Terpisah dari Bahan Mudah Terbakar',
        Carcinogen: 'Carcinogen Liquid Storage - Area Terkontrol Fume Hood',
        Environment: 'Hazardous Liquid Waste Area - Kontainer B3',
        Explosive: 'EXPLOSIVE LIQUID - Ruang Khusus Berstandar ATP',
        Irritant: 'General Liquid Storage - Rak Kimia Basah',
        none: 'General Liquid Storage - Rak Kimia Basah (Non-Hazard)',
    },
    solid: {
        Flammable: 'Flammable Solid Storage - Lemari Kering Tahan Api',
        Corrosive: 'Corrosive Solid Storage - Wadah Plastik Bersegel',
        Toxic: 'Toxic Solid Storage - Lemari Terkunci + Label Jelas',
        Oxidising: 'Oxidizer Solid Storage - Terpisah dari Reduser/Bahan Organik',
        Carcinogen: 'Carcinogen Solid Storage - Area Terkontrol',
        Environment: 'Hazardous Solid Waste Area - Kontainer B3',
        Explosive: 'EXPLOSIVE SOLID - Ruang Khusus Berstandar ATP',
        Irritant: 'General Solid Storage - Rak Kimia Kering',
        none: 'General Solid Storage - Rak Kimia Kering (Non-Hazard)',
    },
    crystal: {
        Flammable: 'Flammable Crystal Storage - Wadah Kaca Gelap + Kering',
        Corrosive: 'Corrosive Crystal Storage - Desikator / Wadah Plastik',
        Toxic: 'Toxic Crystal Storage - Lemari Terkunci + Kelembaban Rendah',
        Oxidising: 'Oxidizer Crystal Storage - Terpisah, Suhu Stabil',
        Carcinogen: 'Carcinogen Crystal Storage - Area Terkontrol',
        Environment: 'Hazardous Crystal Waste Area',
        Explosive: 'EXPLOSIVE CRYSTAL - Ruang Khusus Berstandar ATP',
        Irritant: 'General Crystal Storage - Rak Kering + Silica Gel',
        none: 'General Crystal Storage - Rak Kering + Desikator (Non-Hazard)',
    },
};

function ReagentFormPage({ props }) {
    const { values, errors } = props;
    const [selectedHazards, setSelectedHazards] = useState(props.hazardOptions || []);
    const [physicalForm, setPhysicalForm] = useState(values.reagentForm || '');
    const [reviewAction, setReviewAction] = useState(values.reviewAction || '');
    const [groupSearch, setGroupSearch] = useState('');
    const [categorySearch, setCategorySearch] = useState('');
    const [rows, setRows] = useState([0]);
    const recommendation = !physicalForm
        ? 'Select Form & Hazards to see recommendation...'
        : storageRecommendations[physicalForm]?.[selectedHazards.slice().sort((a, b) => hazardPriority.indexOf(a) - hazardPriority.indexOf(b))[0] || 'none'] || 'General Storage';
    const review = props.review;

    function toggleHazard(name) {
        setSelectedHazards((current) => current.includes(name) ? current.filter((item) => item !== name) : [...current, name]);
    }

    function resetForm() {
        setSelectedHazards(props.hazardOptions || []);
        setPhysicalForm(values.reagentForm || '');
        setReviewAction(values.reviewAction || '');
        setRows([0]);
    }

    function addMsdsRow() {
        setRows((current) => [...current, Math.max(-1, ...current) + 1]);
    }

    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif' }}>
        <header className="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div><h2 className="text-2xl font-bold text-slate-900">{props.mode === 'create' ? 'Add New Reagent' : 'Edit Reagent Details'}</h2><p className="mt-1 text-[13px] text-slate-500">Manage specifications, storage, hazards, and MSDS documents.</p></div>
            <a href={props.urls.cancel} className="inline-flex min-h-10 items-center justify-center rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">Back</a>
        </header>
        {Object.keys(errors).length > 0 && <section role="alert" className="mb-5 rounded-[20px] border border-red-200 bg-red-50 p-5 text-sm text-red-800">
            <h3 className="font-semibold">Please correct the following errors</h3>
            <ul className="mt-2 list-inside list-disc">{Object.values(errors).flat().map((message, index) => <li key={`${message}-${index}`}>{message}</li>)}</ul>
        </section>}
        <form action={props.urls.submit} method="POST" encType="multipart/form-data" onReset={resetForm} className="space-y-5">
            <input type="hidden" name="_token" value={props.csrfToken} />
            {props.method && <input type="hidden" name="_method" value={props.method} />}
            <FormSection title="Basic Information" subtitle="Core details of the reagent">
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <FormInput label="Catalog Number" name="noCatalog" defaultValue={values.noCatalog} required readOnly={props.mode === 'edit'} error={errors.noCatalog?.[0]} />
                    <FormInput label="Reagent Name" name="nameReagen" defaultValue={values.nameReagen} required className="xl:col-span-2" error={errors.nameReagen?.[0]} />
                    <FormInput label="Brand / Merk" name="merk" defaultValue={values.merk} required error={errors.merk?.[0]} />
                    <FormInput label="Pack Size" name="packSize" defaultValue={values.packSize} required error={errors.packSize?.[0]} />
                </div>
            </FormSection>
            <FormSection title="Classification" subtitle="Group and category mapping">
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <SearchSelect label="Reagent Group" name="group_guid" value={values.groupGuid} search={groupSearch} onSearch={setGroupSearch} options={props.groups.filter((item) => item.name.toLowerCase().includes(groupSearch.toLowerCase()))} />
                    <SearchSelect label="Reagent Category" name="category_guid" value={values.categoryGuid} search={categorySearch} onSearch={setCategorySearch} options={props.categories.filter((item) => item.name.toLowerCase().includes(categorySearch.toLowerCase()))} />
                </div>
                {(errors.group_guid || errors.category_guid) && <p className="mt-2 text-sm text-red-600">{errors.group_guid?.[0] || errors.category_guid?.[0]}</p>}
            </FormSection>
            <FormSection title="Storage Logic & Hazards" subtitle="Safety and physical properties">
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <FormSelect label="Physical Form" name="reagent_form" value={physicalForm} onChange={setPhysicalForm} required error={errors.reagent_form?.[0]} options={[
                        ['', 'Select Form'], ['liquid', 'Liquid (Cairan)'], ['solid', 'Solid (Padatan)'], ['crystal', 'Crystal (Kristal)'],
                    ]} />
                    <FormSelect label="Signal Word (GHS)" name="signal_word" defaultValue={values.signalWord} error={errors.signal_word?.[0]} options={[
                        ['', 'Select Signal Word'], ['Danger', 'Danger'], ['Warning', 'Warning'], ['None', 'None'],
                    ]} />
                </div>
                <div className="mt-5 rounded-[20px] border border-blue-100 bg-blue-50 px-5 py-4">
                    <p className="text-xs font-semibold uppercase tracking-wide text-blue-700">Recommended Storage</p>
                    <p className="mt-1 text-sm font-semibold text-blue-900">{recommendation}</p>
                    {errors.recommended_storage_location?.[0] && <p className="mt-2 text-sm text-red-600">{errors.recommended_storage_location[0]}</p>}
                </div>
                <fieldset className="mt-5">
                    <legend className="mb-3 text-sm font-semibold text-slate-700">Hazard Symbols</legend>
                    <div className="grid grid-cols-2 gap-3 sm:grid-cols-4">
                        {props.hazards.map((hazard) => <label key={hazard.name} className={`flex min-h-28 cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border p-3 text-center transition-colors ${selectedHazards.includes(hazard.name) ? 'border-blue-300 bg-blue-50' : 'border-slate-100 bg-slate-50 hover:bg-slate-100'}`}>
                            <input type="checkbox" name="hazardOptions[]" value={hazard.name} checked={selectedHazards.includes(hazard.name)} onChange={() => toggleHazard(hazard.name)} className="sr-only" />
                            <img src={hazard.image} alt="" className="h-10 w-10 object-contain" />
                            <span className="text-xs font-semibold text-slate-700">{hazard.name}</span>
                        </label>)}
                    </div>
                    {errors.hazardOptions?.[0] && <p className="mt-2 text-sm text-red-600">{errors.hazardOptions[0]}</p>}
                </fieldset>
            </FormSection>
            <FormSection title="Details, Pricing & MSDS" subtitle="Storage location, financial data, and safety documents">
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <FormSelect label="Actual Storage Location" name="storage_location_guid" defaultValue={values.storageGuid} className="xl:col-span-2" options={[
                        ['', 'Select Location'], ...props.storageLocations.map((item) => [item.guid, item.label]),
                    ]} error={errors.storage_location_guid?.[0]} />
                    <FormInput label="Price (Rp)" name="price" type="number" min="0" defaultValue={values.price} required error={errors.price?.[0]} />
                    <FormInput label="Buffer Stock Limit" name="buffer_stock" type="number" min="0" defaultValue={values.bufferStock} required error={errors.buffer_stock?.[0]} />
                </div>
                {review?.needsReview && <section className="mt-6 rounded-[20px] border border-amber-200 bg-amber-50 p-5">
                    <h3 className="text-sm font-bold text-amber-900">MSDS annual review required</h3>
                    <p className="mt-1 text-sm text-amber-800">Latest document {review.version || 'without version'}{review.revisionDate ? `, revised ${review.revisionDate}` : ''}; {review.years} years old.</p>
                    <div className="mt-4 grid gap-3 sm:grid-cols-2">
                        <label className="flex cursor-pointer gap-3 rounded-xl border border-amber-200 bg-white p-4 text-sm"><input type="radio" name="review_action" value="upload_new" checked={reviewAction === 'upload_new'} onChange={() => setReviewAction('upload_new')} /><span>Upload a new MSDS version</span></label>
                        <label className="flex cursor-pointer gap-3 rounded-xl border border-amber-200 bg-white p-4 text-sm"><input type="radio" name="review_action" value="no_update" checked={reviewAction === 'no_update'} onChange={() => setReviewAction('no_update')} /><span>No updated version from manufacturer</span></label>
                    </div>
                    {reviewAction === 'no_update' && <label className="mt-4 block"><span className="mb-2 block text-sm font-semibold text-slate-700">Review confirmation note *</span><textarea name="review_no_update_note" required rows="3" defaultValue={values.reviewNote} className="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100" />{errors.review_no_update_note?.[0] && <span className="mt-1 block text-sm text-red-600">{errors.review_no_update_note[0]}</span>}</label>}
                    {errors.review_action?.[0] && <p className="mt-2 text-sm text-red-600">{errors.review_action[0]}</p>}
                </section>}
                {review?.status === 'no_update' && review.reviewedAt && <p className="mt-5 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">Review confirmed on {review.reviewedAt}. {review.note && `Note: “${review.note}”`}</p>}
                {props.documents?.length > 0 && <section className="mt-6 border-t border-slate-100 pt-5">
                    <h3 className="mb-3 text-sm font-semibold text-slate-800">Existing MSDS Documents</h3>
                    <div className="space-y-2">{props.documents.map((document) => <div key={document.id} className="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 px-4 py-3">
                        <div className="min-w-0"><p className="truncate text-sm font-semibold text-slate-800">{document.name} {document.latest && <span className="ml-1 rounded-full bg-green-100 px-2 py-0.5 text-[10px] text-green-800">LATEST</span>}</p><p className="mt-1 text-xs text-slate-500">{[document.version, document.revisionDate, document.notes].filter(Boolean).join(' · ')}</p></div>
                        <div className="flex gap-2"><a href={document.viewUrl} target="_blank" rel="noreferrer" className="rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-800">View</a><button type="submit" form={`delete-msds-${document.id}`} className="rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-800">Delete</button></div>
                    </div>)}</div>
                </section>}
                <section className="mt-6 border-t border-slate-100 pt-5">
                    <div className="mb-4"><h3 className="text-sm font-semibold text-slate-800">{props.mode === 'create' ? 'MSDS Documents (PDF)' : 'Add New MSDS Version'}</h3><p className="mt-1 text-xs text-slate-500">{props.mode === 'create' ? 'Upload at least one PDF. Version and revision date are optional.' : 'Upload one or more new versions; this is optional.'}</p></div>
                    <div className="space-y-3">{rows.map((row, index) => <div key={row} className="grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 md:grid-cols-12 md:items-end">
                        <label className="block md:col-span-5"><span className="mb-2 block text-xs font-semibold text-slate-600">PDF file{props.mode === 'create' && index === 0 && <span className="text-red-600"> *</span>}</span><input type="file" name="msds_files[]" accept="application/pdf,.pdf" required={props.mode === 'create' && index === 0} className="block min-h-11 w-full rounded-full border border-slate-200 bg-white px-3 py-2 text-xs file:mr-2 file:rounded-full file:border-0 file:bg-blue-100 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-blue-800" /><FieldError errors={errors} name="msds_files" /></label>
                        <label className="block md:col-span-2"><span className="mb-2 block text-xs font-semibold text-slate-600">Version</span><input type="text" name="msds_versions[]" placeholder="Rev. A" className="h-10 w-full rounded-full border border-slate-200 bg-white px-3 text-sm" /></label>
                        <label className="block md:col-span-2"><span className="mb-2 block text-xs font-semibold text-slate-600">Revision Date</span><input type="date" name="msds_revision_dates[]" className="h-10 w-full rounded-full border border-slate-200 bg-white px-3 text-sm" /></label>
                        <label className="block md:col-span-2"><span className="mb-2 block text-xs font-semibold text-slate-600">Notes</span><input type="text" name="msds_notes[]" placeholder="Optional" className="h-10 w-full rounded-full border border-slate-200 bg-white px-3 text-sm" /></label>
                        <div className="flex gap-2 md:col-span-1 md:justify-end"><button type="button" aria-label="Add MSDS file row" onClick={addMsdsRow} className="inline-flex h-9 w-9 items-center justify-center rounded-full bg-green-100 text-green-800 hover:bg-green-200"><Icon name="add" /></button>{rows.length > 1 && <button type="button" aria-label="Remove MSDS file row" onClick={() => setRows((current) => current.filter((value) => value !== row))} className="inline-flex h-9 w-9 items-center justify-center rounded-full bg-red-100 text-red-800 hover:bg-red-200"><Icon name="close" /></button>}</div>
                    </div>)}</div>
                    <FieldError errors={errors} name="msds_files.0" />
                </section>
            </FormSection>
            <div className="flex flex-wrap justify-end gap-3"><Button type="reset" className="bg-slate-200 text-slate-700 hover:bg-slate-300">Reset Form</Button><Button type="submit" className="bg-blue-600 text-white shadow-sm hover:bg-blue-700">{props.mode === 'create' ? 'Save Reagent' : 'Update Reagent'}</Button></div>
        </form>
        {props.documents?.map((document) => <form key={document.id} id={`delete-msds-${document.id}`} action={document.deleteUrl} method="POST" className="hidden" onSubmit={(event) => { if (!window.confirm('Delete this MSDS document?')) event.preventDefault(); }}><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="_method" value="DELETE" /></form>)}
    </div>;
}

function FormSection({ title, subtitle, children }) {
    return <section className="rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] sm:p-6">
        <header className="mb-5"><h3 className="text-base font-semibold text-slate-900">{title}</h3><p className="mt-1 text-xs text-slate-500">{subtitle}</p></header>{children}
    </section>;
}

function FormInput({ label, name, type = 'text', defaultValue, required, readOnly, min, className = '', error }) {
    return <label className={`block ${className}`}><span className="mb-2 block text-sm font-semibold text-slate-700">{label}{required && <span className="text-red-600"> *</span>}</span><input type={type} name={name} defaultValue={defaultValue} required={required} readOnly={readOnly} min={min} className={`h-11 w-full rounded-full border border-slate-200 px-4 text-sm outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100 ${readOnly ? 'bg-slate-100 text-slate-500' : 'bg-slate-50 text-slate-800 focus:bg-white'}`} />{error && <span className="mt-1 block text-sm text-red-600">{error}</span>}</label>;
}

function FormSelect({ label, name, options, defaultValue, value, onChange, required, className = '', error }) {
    return <label className={`block ${className}`}><span className="mb-2 block text-sm font-semibold text-slate-700">{label}{required && <span className="text-red-600"> *</span>}</span><select name={name} defaultValue={onChange ? undefined : defaultValue} value={onChange ? value : undefined} required={required} onChange={onChange ? (event) => onChange(event.target.value) : undefined} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm text-slate-800 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100">{options.map(([optionValue, text]) => <option key={`${name}-${optionValue}`} value={optionValue}>{text}</option>)}</select>{error && <span className="mt-1 block text-sm text-red-600">{error}</span>}</label>;
}

function SearchSelect({ label, name, options, value, search, onSearch }) {
    return <label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">{label}</span><input type="search" value={search} onChange={(event) => onSearch(event.target.value)} placeholder={`Search ${label.toLowerCase()}`} className="mb-2 h-10 w-full rounded-full border border-slate-200 bg-white px-4 text-sm outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100" /><select name={name} defaultValue={value} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm text-slate-800 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100"><option value="">Select {label}</option>{options.map((item) => <option key={item.guid} value={item.guid}>{item.name}</option>)}</select></label>;
}

function OrderFormPage({ props }) {
    const [selectedCatalog, setSelectedCatalog] = useState(props.selectedCatalog || '');
    const selected = props.reagents?.find((item) => item.catalog === selectedCatalog);
    const existing = props.mode === 'existing';
    return <div className="mx-auto max-w-4xl bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">{existing ? 'Existing Order Form' : 'New Order Form'}</h2><p className="mt-1 text-[13px] text-slate-500">{existing ? 'Select a registered reagent to place a repeat order.' : 'Fill in the details to submit a reagent order request.'}</p></div><div className="flex gap-2"><a href={existing ? props.urls.new : props.urls.existing} className="inline-flex min-h-10 items-center rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">{existing ? 'New Order' : 'Existing Order'}</a><a href={props.urls.index} className="inline-flex min-h-10 items-center rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">Back</a></div></header>
        {Object.keys(props.errors).length > 0 && <div role="alert" className="mb-4 rounded-[20px] border border-red-200 bg-red-50 p-4 text-sm text-red-800">{Object.values(props.errors).flat().map((message, index) => <p key={`${message}-${index}`}>{message}</p>)}</div>}
        <form action={props.urls.submit} method="POST" className="rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] sm:p-6">
            <input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="status" value="0" /><input type="hidden" name="userId" value="" />
            {existing && <label className="mb-5 block"><span className="mb-2 block text-sm font-semibold text-slate-700">Select Existing Reagent *</span><select required value={selectedCatalog} onChange={(event) => setSelectedCatalog(event.target.value)} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm text-slate-800 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100"><option value="">Choose Reagent</option>{props.reagents.map((item) => <option key={item.catalog} value={item.catalog}>{item.name} ({item.catalog})</option>)}</select>{props.errors.noCatalog?.[0] && <span className="mt-1 block text-sm text-red-600">{props.errors.noCatalog[0]}</span>}</label>}
            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <OrderField label="No Catalog" name="noCatalog" value={existing ? selected?.catalog || '' : props.values.noCatalog} readOnly={existing} required error={props.errors.noCatalog?.[0]} />
                <OrderField label="Reagent Name" name="nameReagen" value={existing ? selected?.name || '' : props.values.name} readOnly={existing} required error={props.errors.nameReagen?.[0]} />
                <OrderField label="Brand / Merk" name="merk" value={existing ? selected?.brand || '' : props.values.brand} readOnly={existing} required error={props.errors.merk?.[0]} />
                <OrderField label="Pack Size" name="packSize" value={existing ? selected?.packSize || '' : props.values.packSize} readOnly={existing} required error={props.errors.packSize?.[0]} />
                <OrderField label="Quantity" name="quantity" type="number" min="1" value={props.values.quantity} required error={props.errors.quantity?.[0]} />
            </div>
            <footer className="mt-6 flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end"><a href={props.urls.cancel} className="inline-flex min-h-10 items-center justify-center rounded-full bg-slate-100 px-5 py-2 text-sm font-semibold text-slate-700">Cancel</a><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Submit Order</Button></footer>
        </form>
    </div>;
}

function OrderField({ label, name, value, readOnly = false, type = 'text', required, min, error }) {
    return <label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">{label}{required && <span className="text-red-600"> *</span>}</span><input type={type} name={name} value={readOnly ? value : undefined} defaultValue={!readOnly ? value : undefined} readOnly={readOnly} required={required} min={min} className={`h-11 w-full rounded-full border border-slate-200 px-4 text-sm outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100 ${readOnly ? 'bg-slate-100 text-slate-500' : 'bg-slate-50 text-slate-800 focus:bg-white'}`} />{error && <span className="mt-1 block text-sm text-red-600">{error}</span>}</label>;
}

function OrderDetailPage({ props }) {
    const { order } = props;
    return <div className="mx-auto max-w-4xl bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6 flex items-center justify-between gap-4"><h2 className="text-2xl font-bold text-slate-900">Order Detail</h2><a href={props.urls.index} className="inline-flex min-h-10 items-center rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">Back to List</a></header>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] sm:p-7"><dl className="grid grid-cols-1 gap-4 sm:grid-cols-2">{[['Catalog No', order.catalog || '—'], ['Reagent Name', order.name || '—'], ['Brand', order.brand || '—'], ['Pack Size', order.packSize || '—'], ['Quantity', order.quantity ?? '—']].map(([label, value]) => <div key={label} className="rounded-xl border border-slate-100 bg-slate-50 p-4"><dt className="text-xs font-semibold uppercase tracking-wide text-slate-500">{label}</dt><dd className="mt-1 text-sm font-semibold tabular-nums text-slate-900">{value}</dd></div>)}<div className="rounded-xl border border-slate-100 bg-slate-50 p-4"><dt className="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</dt><dd className="mt-2"><span className={`rounded-full px-3 py-1 text-xs font-semibold ${order.status === 0 ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800'}`}>{order.status === 0 ? 'Pending' : 'Completed'}</span></dd></div></dl>
            <div className="mt-5 flex flex-wrap gap-x-5 gap-y-2 border-t border-slate-100 pt-4 text-sm text-slate-500"><span><strong className="text-slate-700">Created:</strong> {order.createdAt || '—'}</span><span><strong className="text-slate-700">Days Passed:</strong> <span className="tabular-nums">{order.daysPassed}</span></span></div>
            {order.status === 0 && <form action={props.urls.update} method="POST" className="mt-5 border-t border-slate-100 pt-5"><input type="hidden" name="_token" value={props.csrfToken} /><fieldset><legend className="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Update Status</legend><div className="grid grid-cols-1 gap-3 sm:grid-cols-2">{[['0', 'Pending', 'peer-checked:border-amber-300 peer-checked:bg-amber-50 peer-checked:text-amber-800'], ['1', 'Completed', 'peer-checked:border-green-300 peer-checked:bg-green-50 peer-checked:text-green-800']].map(([value, label, style]) => <label key={value} className="cursor-pointer"><input type="radio" name="status" value={value} defaultChecked={value === '0'} className="peer sr-only" /><span className={`flex min-h-12 items-center justify-center rounded-full border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-600 ${style}`}>{label}</span></label>)}</div></fieldset><div className="mt-4 flex justify-end"><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Save Changes</Button></div></form>}
        </section>
    </div>;
}

function LogbookTakePage({ props }) {
    const { reagent, old, errors } = props;
    const admin = props.mode === 'admin';
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">{admin ? 'Record Usage (Admin)' : 'Record Usage'}</h2><p className="mt-1 text-[13px] text-slate-500">Log reagent consumption and update inventory.</p></div><div className="flex gap-2">{props.urls.admin && <a href={props.urls.admin} className="inline-flex min-h-10 items-center rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">Admin Mode</a>}<a href={props.urls.back} className="inline-flex min-h-10 items-center rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">Back</a></div></header>
        {Object.keys(errors).length > 0 && <div role="alert" className="mb-5 rounded-[20px] border border-red-200 bg-red-50 p-4 text-sm text-red-800">{Object.values(errors).flat().map((message, index) => <p key={`${message}-${index}`}>{message}</p>)}</div>}
        <div className="grid grid-cols-1 gap-5 xl:grid-cols-3">
            <section className="rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><h3 className="mb-4 text-base font-semibold text-slate-900">Reagent Information</h3><dl className="divide-y divide-slate-100">{[['Catalog No.', reagent.catalog], ['Reagent Name', reagent.name], ['Brand', reagent.brand]].map(([label, value]) => <div key={label} className="flex items-center justify-between gap-3 py-3"><dt className="text-sm text-slate-500">{label}</dt><dd className="text-right text-sm font-medium text-slate-800">{value}</dd></div>)}<div className="flex items-center justify-between gap-3 py-3"><dt className="text-sm text-slate-500">Available Stock</dt><dd><span className="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold tabular-nums text-green-800">{reagent.stock}</span></dd></div></dl></section>
            <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] xl:col-span-2"><header className="border-b border-slate-100 px-5 py-4"><h3 className="text-base font-semibold text-slate-900">Usage Details</h3></header><form action={props.urls.submit} method="POST" className="space-y-5 p-5"><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="noCatalog" value={reagent.catalog} /><input type="hidden" name="user_id" value={props.userId || ''} />
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">{admin && <label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Date *</span><input type="date" name="date" required defaultValue={old.date} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" />{errors.date?.[0] && <span className="mt-1 block text-sm text-red-600">{errors.date[0]}</span>}</label>}
                    <label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Batch Number *</span><select name="batch" required defaultValue={old.batch || ''} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100"><option value="" disabled>{props.batches.length ? 'Select batch' : 'No active batches'}</option>{props.batches.map((batch, index) => <option key={`${batch.batch}-${index}`} value={batch.batch}>{batch.batch}{batch.expiry ? ` · Exp ${batch.expiry}` : ''}</option>)}</select>{errors.batch?.[0] && <span className="mt-1 block text-sm text-red-600">{errors.batch[0]}</span>}</label>
                    <label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Quantity Taken *</span><input type="number" name="quantity_taken" min="1" max={admin ? undefined : reagent.stock} required defaultValue={old.quantity} placeholder="0" className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm tabular-nums outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" />{errors.quantity_taken?.[0] && <span className="mt-1 block text-sm text-red-600">{errors.quantity_taken[0]}</span>}</label>
                    {admin && <label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Analyst *</span><select name="analis" required defaultValue={old.analyst || ''} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100"><option value="">Select analyst</option>{props.analysts.map((item) => <option key={item.id} value={item.id}>{item.name} · {item.id}</option>)}</select>{errors.analis?.[0] && <span className="mt-1 block text-sm text-red-600">{errors.analis[0]}</span>}</label>}</div>
                <label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Notes</span><textarea name="note" rows="3" defaultValue={old.note} placeholder="Optional remarks about this usage" className="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" />{errors.note?.[0] && <span className="mt-1 block text-sm text-red-600">{errors.note[0]}</span>}</label>
                <div className="flex justify-end"><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Submit Record</Button></div>
            </form></section>
        </div>
    </div>;
}

function LogbookHistoryPage({ props }) {
    const { reagent } = props;
    const pagination = props.pagination;
    const pageLabel = (label) => label.replace('&laquo; Previous', 'Previous').replace('Next &raquo;', 'Next');
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6 flex items-center justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Reagent History</h2><p className="mt-1 text-[13px] text-slate-500">Usage logs, batch details, and hazard information.</p></div><a href={props.urls.back} className="inline-flex min-h-10 items-center rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">Back</a></header>
        <div className="grid grid-cols-1 gap-5 xl:grid-cols-3"><section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] xl:col-span-2"><header className="border-b border-slate-100 px-5 py-4"><h3 className="text-base font-semibold text-slate-900">General Information</h3></header><dl className="divide-y divide-slate-100">{[['Catalog Number', reagent.catalog], ['Reagent Name', reagent.name], ['Brand', reagent.brand], ['Current Stock', reagent.stock]].map(([label, value]) => <div key={label} className="grid grid-cols-1 gap-1 px-5 py-3 sm:grid-cols-3"><dt className="text-sm text-slate-500">{label}</dt><dd className="text-sm font-medium tabular-nums text-slate-800 sm:col-span-2">{value}</dd></div>)}{props.urls.msds && <div className="grid grid-cols-1 gap-1 px-5 py-3 sm:grid-cols-3"><dt className="text-sm text-slate-500">Safety Data Sheet</dt><dd className="sm:col-span-2"><a href={props.urls.msds} target="_blank" rel="noreferrer" className="rounded-full bg-green-100 px-3 py-1.5 text-xs font-semibold text-green-800">View MSDS</a></dd></div>}</dl></section>
            <div className="space-y-5"><section className="rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><h3 className="mb-3 text-base font-semibold text-slate-900">Hazard Symbols</h3>{reagent.hazards.length ? <div className="grid grid-cols-3 gap-2">{reagent.hazards.map((hazard) => <div key={hazard} className="flex flex-col items-center gap-1 rounded-xl bg-slate-50 p-2"><img src={props.hazardImages[hazard]} alt="" className="h-9 w-9 object-contain" /><span className="text-center text-[10px] font-medium text-slate-600">{hazard}</span></div>)}</div> : <p className="text-sm italic text-slate-400">No hazard symbols assigned</p>}</section>
                <section className="rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><h3 className="mb-3 text-base font-semibold text-slate-900">Active Batches</h3><div className="space-y-2">{props.batches.length ? props.batches.map((batch, index) => <div key={`${batch.batch}-${index}`} className="flex items-center justify-between gap-2 rounded-xl bg-slate-50 px-3 py-2"><span className="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-800">{batch.batch}</span><span className="text-xs text-slate-500">Exp: {batch.expiry}</span></div>) : <p className="text-sm text-slate-500">No batch data available.</p>}</div></section></div>
        </div>
        <section className="mt-5 overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><header className="border-b border-slate-100 px-5 py-4"><h3 className="text-base font-semibold text-slate-900">Usage History</h3></header><div className="overflow-x-auto"><table className="w-full min-w-[700px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400">{['Date', 'Quantity', 'User', 'Note'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}{props.canDelete && <th className="px-5 py-3 text-right">Action</th>}</tr></thead><tbody>{props.history.length ? props.history.map((item) => <tr key={item.guid} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="px-5 py-4 text-sm text-slate-700">{item.date}</td><td className="px-5 py-4"><span className="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold tabular-nums text-green-800">{item.quantity}</span></td><td className="px-5 py-4 text-sm text-slate-700">{item.user}</td><td className="max-w-sm truncate px-5 py-4 text-sm text-slate-500" title={item.note || ''}>{item.note || '—'}</td>{props.canDelete && <td className="px-5 py-4 text-right"><form action={item.deleteUrl} method="POST" onSubmit={(event) => { if (!window.confirm('Delete this history and restore the stock?')) event.preventDefault(); }}><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="_method" value="DELETE" /><button type="submit" className="rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-800">Delete</button></form></td>}</tr>) : <tr><td colSpan={props.canDelete ? 5 : 4} className="px-5 py-12 text-center text-sm text-slate-500">No usage records found for this reagent.</td></tr>}</tbody></table></div>
            {pagination.total > 0 && <footer className="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 px-5 py-4"><p className="text-sm text-slate-500">Showing <strong className="tabular-nums text-slate-700">{pagination.from}–{pagination.to}</strong> of <strong className="tabular-nums text-slate-700">{pagination.total}</strong></p>{pagination.links.length > 3 && <nav aria-label="Pagination" className="flex items-center gap-1">{pagination.links.map((link, index) => <a key={`${link.label}-${index}`} href={link.url || undefined} className={`inline-flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-sm ${link.active ? 'bg-blue-600 font-semibold text-white' : link.url ? 'text-slate-600 hover:bg-slate-100' : 'text-slate-300'}`}>{pageLabel(link.label)}</a>)}</nav>}</footer>}
        </section>
    </div>;
}

function MasterDataPage({ props }) {
    const [adopting, setAdopting] = useState(null);
    const [search, setSearch] = useState(props.search || '');
    const pagination = props.pagination;
    const labelForPage = (label) => label.replace('&laquo; Previous', 'Previous').replace('Next &raquo;', 'Next');
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Master Data Reagen</h2><p className="mt-1 text-[13px] text-slate-500">Browse the shared reagent catalogue and adopt entries into an organization.</p></div><a href={props.urls.addReagent} className="inline-flex min-h-10 items-center gap-2 rounded-full bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700"><Icon name="add" />Add Reagent</a></header>
        <section className="mb-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><form action={props.urls.index} method="GET" className="flex flex-wrap gap-3"><label className="relative min-w-[240px] flex-1"><span className="sr-only">Search master data</span><Icon name="search" className="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" /><input name="search" value={search} onChange={(event) => setSearch(event.target.value)} placeholder="Search catalog, reagent name, or brand" className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 pl-11 pr-4 text-sm outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" /></label><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Apply Filter</Button><a href={props.urls.index} className="inline-flex min-h-10 items-center rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">Reset</a></form></section>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="overflow-x-auto"><table className="w-full min-w-[760px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400">{['Catalog', 'Name', 'Brand', 'Pack Size', 'Adoptions'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}<th className="px-5 py-3 text-right">Actions</th></tr></thead><tbody>{props.masters.length ? props.masters.map((master) => <tr key={master.guid} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="px-5 py-4 font-mono text-xs text-slate-500">{master.catalog}</td><td className="px-5 py-4 text-sm font-semibold text-slate-900">{master.name}</td><td className="px-5 py-4 text-sm text-slate-600">{master.brand || '—'}</td><td className="px-5 py-4 text-sm text-slate-600">{master.packSize || '—'}</td><td className="px-5 py-4"><span className="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">{master.adoptions} organizations</span></td><td className="px-5 py-4 text-right">{['PIC', 'Admin', 'superadmin'].includes(props.role) && <Button type="button" onClick={() => setAdopting(master)} className="min-h-8 bg-green-100 px-3 py-1.5 text-xs text-green-800 hover:bg-green-200">Adopt</Button>}</td></tr>) : <tr><td colSpan="6" className="px-5 py-12 text-center text-sm text-slate-500">No master reagents found.</td></tr>}</tbody></table></div>
            {pagination.total > 0 && <footer className="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 px-5 py-4"><p className="text-sm text-slate-500">Showing <strong className="tabular-nums text-slate-700">{pagination.from}–{pagination.to}</strong> of <strong className="tabular-nums text-slate-700">{pagination.total}</strong></p>{pagination.links.length > 3 && <nav aria-label="Pagination" className="flex items-center gap-1">{pagination.links.map((link, index) => <a key={`${link.label}-${index}`} href={link.url || undefined} className={`inline-flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-sm ${link.active ? 'bg-blue-600 font-semibold text-white' : link.url ? 'text-slate-600 hover:bg-slate-100' : 'text-slate-300'}`}>{labelForPage(link.label)}</a>)}</nav>}</footer>}
        </section>
        {adopting && <Modal title={`Adopt ${adopting.name}`} onClose={() => setAdopting(null)}><form action={adopting.adoptUrl} method="POST" className="space-y-4 p-5"><input type="hidden" name="_token" value={props.csrfToken} />{props.role === 'superadmin' && <FormSelect label="Organization" name="organization_guid" required options={[['', 'Select Organization'], ...props.organizations.map((item) => [item.guid, item.name])]} />}{[['price', 'Price', '0'], ['buffer_stock', 'Buffer Stock', '0']].map(([name, label, value]) => <label key={name} className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">{label} *</span><input type="number" name={name} step="0.01" min="0" defaultValue={value} required className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm" /></label>)}<FormSelect label="Group" name="group_guid" options={[[ '', 'No Group'], ...props.groups.map((item) => [item.guid, item.name])]} /><FormSelect label="Category" name="category_guid" options={[[ '', 'No Category'], ...props.categories.map((item) => [item.guid, item.name])]} /><FormSelect label="Storage Location" name="storage_location_guid" options={[[ '', 'No Location'], ...props.storageLocations.map((item) => [item.guid, item.label])]} /><footer className="flex justify-end gap-2 pt-2"><Button type="button" onClick={() => setAdopting(null)} className="bg-slate-100 text-slate-700">Cancel</Button><Button type="submit" className="bg-green-600 text-white hover:bg-green-700">Adopt Reagent</Button></footer></form></Modal>}
    </div>;
}

function StorageLocationPage({ props }) {
    const [editing, setEditing] = useState(null);
    const [filter, setFilter] = useState('all');
    const pagination = props.pagination;
    const pageLabel = (label) => label.replace('&laquo; Previous', 'Previous').replace('Next &raquo;', 'Next');
    const shown = props.locations.filter((item) => filter === 'all' || item.stateType === filter);
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Storage Locations</h2><p className="mt-1 text-[13px] text-slate-500">Manage cabinets by physical state and allowed hazard class.</p></div><Button type="button" onClick={() => setEditing({ mode: 'create' })} className="bg-blue-600 text-white hover:bg-blue-700"><Icon name="add" />Add Location</Button></header>
        {Object.keys(props.errors).length > 0 && <div role="alert" className="mb-5 rounded-[20px] border border-red-200 bg-red-50 p-4 text-sm text-red-800">{Object.values(props.errors).flat().map((message, index) => <p key={`${message}-${index}`}>{message}</p>)}</div>}
        <section className="mb-5 grid grid-cols-2 gap-3 xl:grid-cols-4">{[['Solid', props.stats.solid], ['Liquid', props.stats.liquid], ['Used Slots', props.stats.used], ['Capacity', props.stats.capacity || 'Unlimited']].map(([label, value]) => <article key={label} className="rounded-[20px] border border-slate-200/70 bg-white p-4 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><p className="text-xs font-semibold uppercase tracking-wide text-slate-500">{label}</p><p className="mt-1 text-xl font-bold tabular-nums text-slate-900">{value}</p></article>)}</section>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><header className="flex flex-wrap justify-end gap-2 border-b border-slate-100 px-5 py-3">{[['all', 'All'], ['solid', 'Solid'], ['liquid', 'Liquid']].map(([value, label]) => <button key={value} type="button" onClick={() => setFilter(value)} className={`rounded-full px-4 py-1.5 text-xs font-semibold ${filter === value ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'}`}>{label}</button>)}</header><div className="overflow-x-auto"><table className="w-full min-w-[820px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400">{['Code', 'Name', 'Type', 'Allowed Hazards', 'Usage'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}<th className="px-5 py-3 text-right">Actions</th></tr></thead><tbody>{shown.length ? shown.map((location) => <tr key={location.guid} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="px-5 py-4 font-mono text-sm font-semibold text-slate-800">{location.code}</td><td className="px-5 py-4 text-sm text-slate-700">{location.name}</td><td className="px-5 py-4"><span className={`rounded-full px-3 py-1 text-xs font-semibold ${location.stateType === 'solid' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800'}`}>{location.stateType === 'solid' ? 'Solid' : 'Liquid'}</span></td><td className="px-5 py-4"><div className="flex flex-wrap gap-1">{location.hazards.length ? location.hazards.map((hazard) => <span key={hazard} className="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-medium text-slate-600">{hazard}</span>) : <span className="text-xs italic text-slate-400">All</span>}</div></td><td className="px-5 py-4 text-sm tabular-nums text-slate-700">{location.usage} / {location.capacity ?? '∞'}</td><td className="px-5 py-4"><div className="flex justify-end gap-2"><Button type="button" onClick={() => setEditing({ mode: 'edit', ...location })} className="min-h-8 bg-indigo-100 px-3 py-1.5 text-xs text-indigo-800">Edit</Button><form action={location.deleteUrl} method="POST" onSubmit={(event) => { if (!window.confirm('Delete this storage location?')) event.preventDefault(); }}><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="_method" value="DELETE" /><button type="submit" className="rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-800">Delete</button></form></div></td></tr>) : <tr><td colSpan="6" className="px-5 py-12 text-center text-sm text-slate-500">No storage locations configured.</td></tr>}</tbody></table></div>{pagination.total > 0 && <footer className="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 px-5 py-4"><p className="text-sm text-slate-500">Showing {pagination.from}–{pagination.to} of {pagination.total}</p>{pagination.links.length > 3 && <nav aria-label="Pagination" className="flex gap-1">{pagination.links.map((link, index) => <a key={`${link.label}-${index}`} href={link.url || undefined} className={`inline-flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-sm ${link.active ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100'}`}>{pageLabel(link.label)}</a>)}</nav>}</footer>}</section>
        {editing && <Modal title={editing.mode === 'create' ? 'Add Storage Location' : 'Edit Storage Location'} onClose={() => setEditing(null)}><form action={editing.mode === 'create' ? props.urls.store : editing.updateUrl} method="POST" className="space-y-4 p-5"><input type="hidden" name="_token" value={props.csrfToken} />{editing.mode === 'edit' && <input type="hidden" name="_method" value="PUT" />}<div className="grid grid-cols-1 gap-3 sm:grid-cols-2">{[['code', 'Code', editing.code], ['name', 'Name', editing.name]].map(([name, label, value]) => <label key={name} className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">{label} *</span><input name={name} required defaultValue={value || ''} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm" /></label>)}</div><div className="grid grid-cols-1 gap-3 sm:grid-cols-2"><FormSelect label="State Type" name="state_type" required defaultValue={editing.stateType || 'solid'} options={ [['solid', 'Solid'], ['liquid', 'Liquid']] } /><label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Capacity (Slots)</span><input type="number" min="1" name="capacity" defaultValue={editing.capacity || ''} placeholder="Unlimited" className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm" /></label></div><fieldset><legend className="mb-2 text-sm font-semibold text-slate-700">Allowed Hazards</legend><div className="grid grid-cols-2 gap-2">{props.hazardOptions.map((hazard) => <label key={hazard} className="flex items-center gap-2 rounded-full bg-slate-50 px-3 py-2 text-xs text-slate-700"><input type="checkbox" name="allowed_hazards[]" value={hazard} defaultChecked={editing.hazards?.includes(hazard)} className="rounded border-slate-300 text-blue-600" />{hazard}</label>)}</div></fieldset><label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Description</span><textarea name="description" rows="2" defaultValue={editing.description || ''} className="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm" /></label><footer className="flex justify-end gap-2"><Button type="button" onClick={() => setEditing(null)} className="bg-slate-100 text-slate-700">Cancel</Button><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Save</Button></footer></form></Modal>}
    </div>;
}

function MsdsListPage({ props }) {
    const [search, setSearch] = useState('');
    const pagination = props.pagination;
    const pageLabel = (label) => label.replace('&laquo; Previous', 'Previous').replace('Next &raquo;', 'Next');
    const shown = props.reagents.filter((item) => `${item.name} ${item.catalog}`.toLowerCase().includes(search.toLowerCase()));
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6"><h2 className="text-2xl font-bold text-slate-900">MSDS Training Materials</h2><p className="mt-1 text-[13px] text-slate-500">Manage and distribute safety training materials for each reagent.</p></header>
        <section className="mb-5 grid grid-cols-2 gap-3 xl:grid-cols-4">{[['Reagents', props.stats.reagents, 'bg-blue-100 text-blue-800'], ['With Materials', props.stats.withMaterials, 'bg-green-100 text-green-800'], ['Without Materials', props.stats.withoutMaterials, 'bg-amber-100 text-amber-800'], ['Files', props.stats.files, 'bg-cyan-100 text-cyan-800']].map(([label, value, tone]) => <article key={label} className="rounded-[20px] border border-slate-200/70 bg-white p-4 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><p className="text-xs font-semibold uppercase tracking-wide text-slate-500">{label}</p><p className={`mt-2 text-xl font-bold tabular-nums ${tone.split(' ')[1]}`}>{value}</p></article>)}</section>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><header className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4"><div><h3 className="text-base font-semibold text-slate-900">Reagents & Training Materials</h3><p className="mt-1 text-xs text-slate-500">Training-material coverage across the reagent catalogue.</p></div><label className="relative w-full sm:w-72"><span className="sr-only">Search reagents</span><Icon name="search" className="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" /><input type="search" value={search} onChange={(event) => setSearch(event.target.value)} placeholder="Search reagent" className="h-10 w-full rounded-full border border-slate-200 bg-slate-50 pl-10 pr-4 text-sm outline-none focus:border-blue-400 focus:bg-white" /></label></header><div className="overflow-x-auto"><table className="w-full min-w-[820px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400">{['Reagent', 'Training Status', 'Materials', 'Latest Material'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}<th className="px-5 py-3 text-right">Actions</th></tr></thead><tbody>{shown.length ? shown.map((item) => <tr key={item.guid} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="px-5 py-4"><p className="text-sm font-semibold text-slate-900">{item.name}</p><p className="mt-1 font-mono text-xs text-slate-500">{item.catalog}</p></td><td className="px-5 py-4"><span className={`rounded-full px-3 py-1 text-xs font-semibold ${item.count ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800'}`}>{item.count ? 'Available' : 'Missing'}</span></td><td className="px-5 py-4"><span className="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold tabular-nums text-slate-700">{item.count} files</span></td><td className="px-5 py-4">{item.latest ? <div><p className="max-w-[220px] truncate text-sm font-medium text-slate-800">{item.latest.title}</p><p className="mt-1 text-xs text-slate-500">{item.latest.size} · {item.latest.type}</p></div> : <span className="text-sm italic text-slate-400">No material</span>}</td><td className="px-5 py-4"><div className="flex justify-end gap-2"><a href={item.uploadUrl} className="rounded-full bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">Upload</a><a href={item.manageUrl} className="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">Manage</a></div></td></tr>) : <tr><td colSpan="5" className="px-5 py-12 text-center text-sm text-slate-500">No reagents found.</td></tr>}</tbody></table></div>{pagination.total > 0 && <footer className="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 px-5 py-4"><p className="text-sm text-slate-500">Showing {pagination.from}–{pagination.to} of {pagination.total}</p>{pagination.links.length > 3 && <nav aria-label="Pagination" className="flex gap-1">{pagination.links.map((link, index) => <a key={`${link.label}-${index}`} href={link.url || undefined} className={`inline-flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-sm ${link.active ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100'}`}>{pageLabel(link.label)}</a>)}</nav>}</footer>}</section>
    </div>;
}

function StockOpnameListPage({ props }) {
    const page = props.pagination;
    const pageLabel = (label) => label.replace('&laquo; Previous', 'Previous').replace('Next &raquo;', 'Next');
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6"><h2 className="text-2xl font-bold text-slate-900">Stock Opname History</h2><p className="mt-1 text-[13px] text-slate-500">Browse and manage past stock reconciliation periods.</p></header>
        <form action={props.urls.index} method="GET" className="mb-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="grid grid-cols-1 items-end gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <label className="block"><span className="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Month</span><select name="month" defaultValue={props.filters.month} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100"><option value="">All Months</option>{props.months.map((month) => <option key={month.value} value={month.value}>{month.label}</option>)}</select></label>
            <label className="block"><span className="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Year</span><select name="year" defaultValue={props.filters.year} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100"><option value="">All Years</option>{props.years.map((year) => <option key={year} value={year}>{year}</option>)}</select></label>
            <div className="flex gap-2"><Button type="submit" className="flex-1 bg-blue-600 text-white hover:bg-blue-700"><Icon name="search" />Search</Button><a href={props.urls.index} className="inline-flex min-h-10 items-center justify-center rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Reset</a></div>
        </div></form>
        <section className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">{props.periods.length ? props.periods.map((period) => <article key={`${period.year}-${period.month}`} className="rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] transition-shadow hover:shadow-md"><div className="mb-4 flex items-start justify-between gap-3"><div><h3 className="text-xl font-bold text-slate-900">{period.monthName}</h3><p className="text-sm tabular-nums text-slate-500">{period.year}</p></div><span className={`rounded-full px-3 py-1 text-xs font-semibold ${period.complete ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800'}`}>{period.complete ? 'Complete' : 'Pending'}</span></div><a href={period.url} className="inline-flex min-h-9 w-full items-center justify-center gap-2 rounded-full bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-800 hover:bg-blue-200"><Icon name="view" />View Details</a></article>) : <div className="col-span-full rounded-[20px] border border-dashed border-slate-300 bg-white px-6 py-14 text-center"><p className="text-sm font-semibold text-slate-700">No records found</p><p className="mt-1 text-sm text-slate-500">Try another period filter.</p></div>}</section>
        {page.total > 0 && <footer className="mt-5 flex flex-wrap items-center justify-between gap-4 rounded-[20px] border border-slate-200/70 bg-white px-5 py-4"><p className="text-sm text-slate-500">Showing <strong className="tabular-nums text-slate-700">{page.from}–{page.to}</strong> of <strong className="tabular-nums text-slate-700">{page.total}</strong></p>{page.links.length > 3 && <nav aria-label="Pagination" className="flex items-center gap-1">{page.links.map((link, index) => <a key={`${link.label}-${index}`} href={link.url || undefined} className={`inline-flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-sm ${link.active ? 'bg-blue-600 font-semibold text-white' : link.url ? 'text-slate-600 hover:bg-slate-100' : 'text-slate-300'}`}>{pageLabel(link.label)}</a>)}</nav>}</footer>}
    </div>;
}

function StockOpnameDetailPage({ props }) {
    const [rows, setRows] = useState(props.reagents);
    const [complete, setComplete] = useState(props.complete);
    const [selected, setSelected] = useState(null);
    const [actual, setActual] = useState('');
    const [note, setNote] = useState('');
    const [saving, setSaving] = useState(false);
    const [status, setStatus] = useState('');
    const [formError, setFormError] = useState('');

    function openEdit(row) {
        setSelected(row);
        setActual('');
        setNote('');
        setStatus('');
        setFormError('');
    }

    function closeEdit() {
        setSelected(null);
        setFormError('');
    }

    function updateStatus(value) {
        setActual(value);
        const actualValue = Number(value) || 0;
        const difference = selected.expected - actualValue;
        setStatus(difference === 0 ? 'Equal' : difference < 0 ? `Deficient by ${Math.abs(difference)}` : `Excess by ${difference}`);
    }

    async function saveStock() {
        if (!actual) {
            setFormError('Please enter actual quantity.');
            return;
        }
        setSaving(true);
        try {
            const response = await fetch(props.urls.update, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': props.csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ id: selected.id, quantity_actual: actual, status, catatan: note, user_id: props.userId }),
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Failed to update stock opname.');
            const updatedRows = rows.map((row) => row.id === selected.id ? { ...row, actual: Number(actual), current: Number(actual), status, counted: true } : row);
            setRows(updatedRows);
            setComplete(updatedRows.length > 0 && updatedRows.every((row) => row.counted));
            setSelected(null);
            if (window.Swal) window.Swal.fire({ title: 'Success', text: 'Stock opname updated successfully.', icon: 'success', timer: 1500, showConfirmButton: false });
        } catch (error) {
            setFormError(error.message || 'Failed to update stock. Please try again.');
        } finally {
            setSaving(false);
        }
    }

    async function confirmForm(event, title, text) {
        event.preventDefault();
        const form = event.currentTarget;
        const result = window.Swal ? await window.Swal.fire({ title, text, icon: 'question', showCancelButton: true, confirmButtonColor: '#2563EB', cancelButtonColor: '#64748B', customClass: { popup: 'rounded-[20px]' } }) : { isConfirmed: window.confirm(`${title}\n${text}`) };
        if (result.isConfirmed) form.submit();
    }

    useEffect(() => {
        if (!selected) return undefined;
        const closeOnEscape = (event) => event.key === 'Escape' && closeEdit();
        window.addEventListener('keydown', closeOnEscape);
        return () => window.removeEventListener('keydown', closeOnEscape);
    }, [selected]);

    const number = (value) => new Intl.NumberFormat('id-ID').format(Number(value || 0));
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Stock Reagen {props.period}</h2><p className="mt-1 text-[13px] text-slate-500">Review and reconcile inventory for this period.</p></div><div className="flex flex-wrap items-center gap-2"><span className={`rounded-full px-3 py-1.5 text-sm font-semibold ${complete ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800'}`}>{complete ? 'Opname Complete' : 'Opname Pending'}</span>
            <form action={props.urls.finalize} method="POST" onSubmit={(event) => confirmForm(event, 'Finalize Stock Opname?', 'Ensure every reagent has been counted before finalizing.')}><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="month" value={props.month} /><input type="hidden" name="year" value={props.year} /><Button type="submit" disabled={complete} className="bg-green-600 text-white hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-50">Finalize</Button></form>
            <form action={props.urls.generate} method="POST" onSubmit={(event) => confirmForm(event, 'Generate Stock?', 'Completed stock opname data will be preserved.')}><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="month" value={props.month} /><input type="hidden" name="year" value={props.year} /><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700"><Icon name="reset" />Generate Stock</Button></form>
            <a href={props.urls.index} className="inline-flex min-h-10 items-center rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">Back</a>
        </div></header>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="overflow-x-auto"><table className="w-full min-w-[1100px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400">{['Catalog', 'Name', 'Brand', 'Pack Size', 'Prev', 'In', 'Out', 'Current', 'Status', 'SO'].map((label) => <th key={label} className="px-4 py-3 text-center first:text-left">{label}</th>)}<th className="px-4 py-3 text-right">Action</th></tr></thead><tbody>{rows.length ? rows.map((row) => <tr key={row.id} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="px-4 py-4 font-mono text-xs text-slate-600">{row.catalog}</td><td className="px-4 py-4 text-sm font-medium text-slate-800">{row.name}</td><td className="px-4 py-4 text-sm text-slate-600">{row.brand}</td><td className="px-4 py-4 text-sm text-slate-600">{row.packSize}</td><td className="px-4 py-4 text-center text-sm tabular-nums text-slate-700">{number(row.before)}</td><td className="px-4 py-4 text-center text-sm tabular-nums text-green-700">{number(row.in)}</td><td className="px-4 py-4 text-center text-sm tabular-nums text-red-700">{number(row.out)}</td><td className="px-4 py-4 text-center text-sm font-semibold tabular-nums text-slate-900">{number(row.current)}</td><td className="px-4 py-4 text-center text-sm text-slate-600">{row.status || '—'}</td><td className="px-4 py-4 text-center"><span className={`rounded-full px-3 py-1 text-xs font-semibold ${row.counted ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800'}`}>{row.counted ? 'Done' : 'Pending'}</span></td><td className="px-4 py-4 text-right"><Button type="button" onClick={() => openEdit(row)} className="min-h-8 bg-slate-100 px-3 py-1.5 text-xs text-slate-700 hover:bg-slate-200">Edit</Button></td></tr>) : <tr><td colSpan="11" className="px-5 py-12 text-center text-sm text-slate-500">No reagent stock data for this period.</td></tr>}</tbody></table></div></section>
        {selected && <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4" onMouseDown={(event) => event.target === event.currentTarget && closeEdit()}><section role="dialog" aria-modal="true" aria-labelledby="opname-modal-title" className="w-full max-w-lg overflow-hidden rounded-[20px] border border-slate-100 bg-white shadow-2xl"><header className="flex items-center justify-between border-b border-slate-100 px-5 py-4"><h3 id="opname-modal-title" className="text-base font-semibold text-slate-900">Update Stock Opname</h3><button type="button" onClick={closeEdit} aria-label="Close dialog" className="rounded-full p-2 text-slate-500 hover:bg-slate-100"><Icon name="close" /></button></header><div className="space-y-5 p-5"><dl className="grid grid-cols-2 gap-3 text-sm"><div><dt className="text-xs text-slate-500">Catalog No.</dt><dd className="font-medium text-slate-900">{selected.catalog}</dd></div><div><dt className="text-xs text-slate-500">Reagent</dt><dd className="font-medium text-slate-900">{selected.name}</dd></div><div><dt className="text-xs text-slate-500">Expected</dt><dd className="font-semibold tabular-nums text-slate-900">{number(selected.expected)}</dd></div><div><dt className="text-xs text-slate-500">Current actual</dt><dd className="font-semibold tabular-nums text-slate-900">{number(selected.current)}</dd></div></dl><label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Actual Quantity *</span><input type="number" min="0" value={actual} onChange={(event) => updateStatus(event.target.value)} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm tabular-nums outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" /></label><label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Calculated Status</span><input type="text" readOnly value={status} className="h-11 w-full rounded-full border border-slate-200 bg-slate-100 px-4 text-sm text-slate-500" /></label><label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Note</span><textarea rows="2" value={note} onChange={(event) => setNote(event.target.value)} className="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" /></label>{formError && <p role="alert" className="text-sm text-red-600">{formError}</p>}</div><footer className="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4"><Button type="button" onClick={closeEdit} className="bg-white text-slate-700 hover:bg-slate-100">Cancel</Button><Button type="button" onClick={saveStock} disabled={saving} className="bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-60">{saving ? 'Saving…' : 'Save Changes'}</Button></footer></section></div>}
    </div>;
}

function ReportIndexPage({ props }) {
    const tones = {
        blue: 'bg-blue-100 text-blue-800',
        green: 'bg-green-100 text-green-800',
        cyan: 'bg-cyan-100 text-cyan-800',
        indigo: 'bg-indigo-100 text-indigo-800',
        red: 'bg-red-100 text-red-800',
        amber: 'bg-amber-100 text-amber-800',
        slate: 'bg-slate-100 text-slate-700',
    };
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6"><h2 className="text-2xl font-bold text-slate-900">Report Management</h2><p className="mt-1 text-[13px] text-slate-500">Browse inventory, usage, expiry, and reconciliation reports.</p></header>
        <section className="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">{props.reports.map((report) => <article key={report.title} className="flex min-h-48 flex-col rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] transition-shadow hover:shadow-md"><div className="flex items-center gap-3"><span className={`flex h-10 w-10 items-center justify-center rounded-xl ${tones[report.tone]}`}><Icon name={report.icon} className="h-5 w-5" /></span><h3 className="text-base font-semibold text-slate-900">{report.title}</h3></div><p className="mt-4 flex-1 text-sm leading-6 text-slate-500">{report.description}</p><a href={report.url} className="mt-5 inline-flex min-h-10 items-center justify-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Open Report<Icon name="view" className="h-4 w-4" /></a></article>)}</section>
    </div>;
}

function DashboardPage({ props }) {
    const [reagents, setReagents] = useState([]);
    const [selectedCatalog, setSelectedCatalog] = useState('');
    const [expiryWarning, setExpiryWarning] = useState(false);
    const chartRefs = useRef([]);
    const number = (value) => new Intl.NumberFormat('id-ID').format(Number(value || 0));
    const statTones = {
        green: 'bg-green-100 text-green-800',
        blue: 'bg-blue-100 text-blue-800',
        amber: 'bg-amber-100 text-amber-800',
        cyan: 'bg-cyan-100 text-cyan-800',
    };

    useEffect(() => {
        let active = true;
        fetch(props.urls.reagentList, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then((response) => response.json())
            .then((items) => {
                if (!active) return;
                setReagents(items);
                if (items.length) setSelectedCatalog(items[0].noCatalog);
            })
            .catch(() => setReagents([]));
        return () => { active = false; };
    }, [props.urls.reagentList]);

    useEffect(() => {
        if (!selectedCatalog || !window.Chart) return undefined;
        let active = true;
        Promise.all([
            fetch(`${props.urls.inflow}?noCatalog=${encodeURIComponent(selectedCatalog)}`).then((response) => response.json()),
            fetch(`${props.urls.outflow}?noCatalog=${encodeURIComponent(selectedCatalog)}`).then((response) => response.json()),
            fetch(`${props.urls.deviation}?noCatalog=${encodeURIComponent(selectedCatalog)}`).then((response) => response.json()),
            fetch(`${props.urls.expiry}?noCatalog=${encodeURIComponent(selectedCatalog)}`).then((response) => response.json()),
        ]).then(([inflow, outflow, deviation, expiry]) => {
            if (!active) return;
            chartRefs.current.forEach((chart) => chart?.destroy());
            chartRefs.current = [];
            const chartDefaults = { responsive: true, maintainAspectRatio: false, plugins: { legend: { labels: { usePointStyle: true, color: '#64748B' } } } };
            const trend = document.getElementById('dashboard-stock-trend');
            if (trend) chartRefs.current.push(new window.Chart(trend, {
                type: 'line',
                data: { labels: inflow.map((item) => item.month), datasets: [
                    { label: 'Stock Inflow', data: inflow.map((item) => Number(item.total_quantity)), borderColor: '#059669', backgroundColor: 'rgba(5,150,105,0.10)', fill: true, tension: 0.35 },
                    { label: 'Stock Usage', data: outflow.map((item) => Number(item.total_quantity)), borderColor: '#DC2626', backgroundColor: 'rgba(220,38,38,0.08)', fill: true, tension: 0.35 },
                ] },
                options: { ...chartDefaults, scales: { x: { grid: { display: false }, ticks: { color: '#64748B' } }, y: { beginAtZero: true, grid: { color: '#E2E8F0' }, ticks: { precision: 0, color: '#64748B' } } } },
            }));
            const deviationCanvas = document.getElementById('dashboard-deviation');
            if (deviationCanvas) chartRefs.current.push(new window.Chart(deviationCanvas, {
                type: 'line',
                data: { labels: deviation.labels, datasets: [{ label: 'Usage Deviation', data: deviation.values.map(Number), borderColor: '#64748B', borderWidth: 2, tension: 0.35, fill: { target: 'origin', above: 'rgba(220,38,38,0.10)', below: 'rgba(5,150,105,0.10)' }, pointBackgroundColor: (context) => context.raw >= 0 ? '#DC2626' : '#059669' }] },
                options: { ...chartDefaults, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }, ticks: { color: '#64748B', maxTicksLimit: 12 } }, y: { grid: { color: '#E2E8F0' }, ticks: { color: '#64748B' } } } },
            }));
            const expiryCanvas = document.getElementById('dashboard-expiry');
            if (expiryCanvas) {
                setExpiryWarning(expiry.some((item) => item.monthsRemaining <= 3));
                chartRefs.current.push(new window.Chart(expiryCanvas, {
                    type: 'bar',
                    data: { labels: expiry.map((item) => `Batch: ${item.batch}`), datasets: [{ label: 'Months Remaining', data: expiry.map((item) => Math.max(0, Number(item.monthsRemaining))), backgroundColor: expiry.map((item) => Number(item.monthsRemaining) <= 3 ? '#DC6B62' : '#36A884'), borderRadius: 8, barThickness: 14 }] },
                    options: { ...chartDefaults, indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, grid: { color: '#E2E8F0' }, ticks: { color: '#64748B', callback: (value) => `${value} mo` } }, y: { grid: { display: false }, ticks: { color: '#475569' } } } },
                }));
            }
        }).catch(() => setExpiryWarning(false));
        return () => {
            active = false;
            chartRefs.current.forEach((chart) => chart?.destroy());
            chartRefs.current = [];
        };
    }, [selectedCatalog, props.urls]);

    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6"><h2 className="text-2xl font-bold text-slate-900">Dashboard</h2><p className="mt-1 text-[13px] text-slate-500">Inventory position and reagent activity.</p></header>
        <section className="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">{props.stats.map((stat) => <article key={stat.title} className="rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><p className="text-xs font-semibold uppercase tracking-wide text-slate-500">{stat.title}</p><p className={`mt-2 text-2xl font-bold tabular-nums ${statTones[stat.tone].split(' ')[1]}`}>{number(stat.value)}</p><p className="mt-1 text-xs text-slate-400">{stat.sub}</p></article>)}</section>
        <section className="mb-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] sm:p-6"><header className="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"><div><h3 className="text-base font-semibold text-slate-900">Reagent Analysis</h3><p className="mt-1 text-xs text-slate-500">Compare stock inflow and usage.</p></div><label className="block w-full sm:w-80"><span className="sr-only">Select reagent</span><select value={selectedCatalog} onChange={(event) => setSelectedCatalog(event.target.value)} className="h-10 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100"><option value="">Select Reagent</option>{reagents.map((item) => <option key={item.noCatalog} value={item.noCatalog}>{item.nameReagen} ({item.noCatalog})</option>)}</select></label></header><div className="h-72"><canvas id="dashboard-stock-trend" /></div></section>
        <section className="mb-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] sm:p-6"><header className="mb-5"><h3 className="text-base font-semibold text-slate-900">Monthly Usage Deviation</h3><p className="mt-1 text-xs text-slate-500">Actual usage compared with its 12-month mean.</p></header><div className="h-72"><canvas id="dashboard-deviation" /></div></section>
        <section className="mb-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] sm:p-6"><header className="mb-5 flex flex-wrap items-center justify-between gap-3"><div><h3 className="text-base font-semibold text-slate-900">Batch Expiry Timeline</h3><p className="mt-1 text-xs text-slate-500">Estimated remaining shelf life by batch.</p></div><div className="flex gap-4 text-xs text-slate-600"><span className="flex items-center gap-2"><i className="h-2.5 w-2.5 rounded-full bg-red-500" />≤ 3 months</span><span className="flex items-center gap-2"><i className="h-2.5 w-2.5 rounded-full bg-green-600" />Safe</span></div></header><div className="h-72"><canvas id="dashboard-expiry" /></div>{expiryWarning && <div className="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-red-100 bg-red-50 p-4"><p className="text-sm font-semibold text-red-800">Some batches expire within three months.</p><a href={props.urls.orders} className="rounded-full bg-red-600 px-4 py-2 text-xs font-semibold text-white hover:bg-red-700">Open Orders</a></div>}</section>
        <section className="grid grid-cols-1 gap-4 xl:grid-cols-3">{[
            { title: 'Zero Stock', description: 'Out-of-stock reagents', rows: props.zeroStock, empty: 'All stocks available', tone: 'red', value: (row) => '0' },
            { title: 'Recent Orders', description: 'Procurement requests', rows: props.orders, empty: 'No orders recorded', tone: 'blue', value: (row) => row.quantity },
            { title: 'Expiring Soon', description: 'Critical expiration dates', rows: props.expiring, empty: 'No expiring batches', tone: 'amber', value: (row) => row.date },
        ].map((list) => <article key={list.title} className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><header className="flex items-center justify-between border-b border-slate-100 px-5 py-4"><div><h3 className="text-base font-semibold text-slate-900">{list.title}</h3><p className="mt-1 text-xs text-slate-500">{list.description}</p></div><span className={`rounded-full px-3 py-1 text-xs font-semibold ${statTones[list.tone] || 'bg-slate-100 text-slate-700'}`}>{list.rows.length}</span></header><div className="max-h-80 space-y-2 overflow-y-auto p-4">{list.rows.length ? list.rows.map((row, index) => <div key={`${row.catalog}-${index}`} className="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3 py-3"><div className="min-w-0"><p className="truncate text-sm font-semibold text-slate-800">{row.name}</p><p className="mt-1 truncate font-mono text-[11px] text-slate-500">{row.catalog}</p></div><span className="shrink-0 rounded-full bg-white px-3 py-1 text-xs font-semibold tabular-nums text-slate-700">{list.value(row)}</span></div>) : <p className="py-8 text-center text-sm text-slate-500">{list.empty}</p>}</div></article>)}</section>
    </div>;
}

function MsdsUploadPage({ props }) {
    const inputRef = useRef(null);
    const [file, setFile] = useState(null);
    const [dragging, setDragging] = useState(false);
    const [fileError, setFileError] = useState('');
    const [trainers, setTrainers] = useState(props.old.trainers.length ? props.old.trainers : ['']);
    function selectFile(candidate) {
        if (!candidate) return;
        if (candidate.size > 20 * 1024 * 1024) {
            setFileError('File size must be 20 MB or less.');
            setFile(null);
            if (inputRef.current) inputRef.current.value = '';
            return;
        }
        setFileError('');
        setFile(candidate);
        if (inputRef.current && inputRef.current.files?.[0] !== candidate) {
            const transfer = new DataTransfer();
            transfer.items.add(candidate);
            inputRef.current.files = transfer.files;
        }
    }
    function removeFile(event) {
        event.stopPropagation();
        setFile(null);
        setFileError('');
        if (inputRef.current) inputRef.current.value = '';
    }
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6"><a href={props.urls.index} className="text-xs font-semibold text-blue-700 hover:text-blue-800">Back to MSDS List</a><h2 className="mt-2 text-2xl font-bold text-slate-900">Upload Training Material</h2><p className="mt-1 text-[13px] text-slate-500">Add safety training material for this reagent.</p></header>
        <section className="mb-5 flex flex-wrap items-center gap-4 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><span className="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-800"><Icon name="document" className="h-6 w-6" /></span><div className="min-w-0 flex-1"><h3 className="text-base font-semibold text-slate-900">{props.reagent.name}</h3><p className="mt-1 font-mono text-xs text-slate-500">{props.reagent.catalog} · {props.reagent.brand} · {props.reagent.packSize}</p></div><span className="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">{props.reagent.documentCount} files</span></section>
        {Object.keys(props.errors).length > 0 && <div role="alert" className="mb-5 rounded-[20px] border border-red-200 bg-red-50 p-4 text-sm text-red-800">{Object.values(props.errors).flat().map((message, index) => <p key={`${message}-${index}`}>{message}</p>)}</div>}
        <form action="/msds/store" method="POST" encType="multipart/form-data" className="rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] sm:p-6"><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="reagen_guid" value={props.reagent.guid} />
            <label className="mb-2 block text-sm font-semibold text-slate-700">Training File *</label><div role="button" tabIndex={0} onKeyDown={(event) => event.key === 'Enter' && inputRef.current?.click()} onClick={() => inputRef.current?.click()} onDragOver={(event) => { event.preventDefault(); setDragging(true); }} onDragLeave={() => setDragging(false)} onDrop={(event) => { event.preventDefault(); setDragging(false); selectFile(event.dataTransfer.files?.[0]); }} className={`flex min-h-56 cursor-pointer flex-col items-center justify-center rounded-[20px] border-2 border-dashed px-5 py-8 text-center transition-colors ${dragging ? 'border-blue-400 bg-blue-50' : file ? 'border-green-300 bg-green-50' : 'border-slate-300 bg-slate-50 hover:border-blue-300 hover:bg-blue-50/50'}`}>
                <input ref={inputRef} type="file" name="msds_file" accept=".pdf,.ppt,.pptx,application/pdf,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation" required className="sr-only" onChange={(event) => selectFile(event.target.files?.[0])} />
                {file ? <><span className="flex h-14 w-14 items-center justify-center rounded-full bg-green-100 text-green-800"><Icon name="enable" className="h-7 w-7" /></span><p className="mt-4 max-w-full break-all text-sm font-semibold text-slate-800">{file.name}</p><p className="mt-1 text-xs text-slate-500">{(file.size / 1024 / 1024).toFixed(2)} MB</p><button type="button" onClick={removeFile} className="mt-3 rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-800">Remove File</button></> : <><span className="flex h-14 w-14 items-center justify-center rounded-full bg-blue-100 text-blue-800"><Icon name="add" className="h-7 w-7" /></span><p className="mt-4 text-sm font-semibold text-slate-800">Click or drop a file here</p><p className="mt-1 text-xs text-slate-500">PDF, PPT, or PPTX · 20 MB maximum</p></>}
            </div>{fileError && <p role="alert" className="mt-2 text-sm text-red-600">{fileError}</p>}{props.errors.msds_file?.[0] && <p className="mt-2 text-sm text-red-600">{props.errors.msds_file[0]}</p>}
            <label className="mt-5 block"><span className="mb-2 block text-sm font-semibold text-slate-700">Document Title</span><input name="document_title" defaultValue={props.old.title} placeholder="Optional training material title" className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" />{props.errors.document_title?.[0] && <span className="mt-1 block text-sm text-red-600">{props.errors.document_title[0]}</span>}</label>
            <fieldset className="mt-5"><legend className="mb-2 text-sm font-semibold text-slate-700">Trainer Names <span className="font-normal text-slate-400">(optional)</span></legend><div className="space-y-2">{trainers.map((trainer, index) => <div key={index} className="flex gap-2"><input name="trainers[]" defaultValue={trainer} placeholder="Trainer name" className="h-10 min-w-0 flex-1 rounded-full border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-400 focus:bg-white" />{trainers.length > 1 && <button type="button" aria-label="Remove trainer" onClick={() => setTrainers((current) => current.filter((_, row) => row !== index))} className="h-10 w-10 rounded-full bg-red-100 text-red-800"><Icon name="close" /></button>}</div>)}</div><button type="button" onClick={() => setTrainers((current) => [...current, ''])} className="mt-3 inline-flex min-h-9 items-center gap-2 rounded-full bg-blue-100 px-4 py-2 text-xs font-semibold text-blue-800"><Icon name="add" />Add Trainer</button></fieldset>
            <footer className="mt-6 flex justify-end gap-2 border-t border-slate-100 pt-5"><a href={props.urls.manage} className="inline-flex min-h-10 items-center rounded-full bg-slate-100 px-5 py-2 text-sm font-semibold text-slate-700">Cancel</a><Button type="submit" disabled={!file} className="bg-blue-600 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">Upload Material</Button></footer>
        </form>
    </div>;
}

function MsdsManagePage({ props }) {
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><a href={props.urls.index} className="text-xs font-semibold text-blue-700 hover:text-blue-800">Back to MSDS List</a><h2 className="mt-2 text-2xl font-bold text-slate-900">Training Materials: {props.reagent.name}</h2><p className="mt-1 font-mono text-xs text-slate-500">{props.reagent.catalog} · {props.documents.length} files</p></div><a href={props.urls.upload} className="inline-flex min-h-10 items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"><Icon name="add" />Upload New Material</a></header>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]">{props.documents.length ? <div className="divide-y divide-slate-100">{props.documents.map((doc) => <article key={doc.id} className="flex flex-col gap-4 p-5 md:flex-row md:items-center"><div className="flex min-w-0 flex-1 items-center gap-4"><span className="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600"><Icon name="document" className="h-5 w-5" /></span><div className="min-w-0"><h3 className="truncate text-sm font-semibold text-slate-900">{doc.title}</h3><p className="mt-1 text-xs text-slate-500">{doc.size} · {doc.type} · {doc.createdAt}</p></div></div><div className="flex flex-1 flex-wrap gap-2">{doc.trainers.length ? doc.trainers.map((trainer) => <span key={trainer} className="rounded-full bg-blue-100 px-3 py-1 text-[11px] font-semibold text-blue-800">{trainer}</span>) : <span className="text-xs italic text-slate-400">No trainers listed</span>}</div><div className="flex gap-2"><a href={doc.viewUrl} target="_blank" rel="noreferrer" className="inline-flex min-h-9 items-center rounded-full bg-blue-100 px-4 py-2 text-xs font-semibold text-blue-800">View</a><form action={doc.deleteUrl} method="POST" onSubmit={(event) => { if (!window.confirm('Delete this training material?')) event.preventDefault(); }}><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="_method" value="DELETE" /><button type="submit" className="inline-flex min-h-9 items-center rounded-full bg-red-100 px-4 py-2 text-xs font-semibold text-red-800">Delete</button></form></div></article>)}</div> : <div className="px-6 py-16 text-center"><p className="text-sm font-semibold text-slate-800">No training materials yet</p><p className="mt-1 text-sm text-slate-500">Upload a PDF or PowerPoint material for this reagent.</p><a href={props.urls.upload} className="mt-4 inline-flex min-h-9 items-center rounded-full bg-blue-600 px-4 py-2 text-xs font-semibold text-white">Upload Material</a></div>}</section>
    </div>;
}

function AuditListPage({ props }) {
    const pagination = props.pagination;
    const labelForPage = (label) => label.replace('&laquo; Previous', 'Previous').replace('Next &raquo;', 'Next');
    const display = (value) => value == null ? 'null' : typeof value === 'object' ? JSON.stringify(value) : String(value);
    const eventTone = (event) => event === 'created' ? 'bg-green-100 text-green-800' : event === 'updated' ? 'bg-amber-100 text-amber-800' : event === 'deleted' ? 'bg-red-100 text-red-800' : 'bg-slate-100 text-slate-700';
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Audit Trail Log</h2><p className="mt-1 text-[13px] text-slate-500">Track system changes, user activity, and data modifications.</p></div><a href={props.urls.index} className="inline-flex min-h-10 items-center rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">Reset Filters</a></header>
        <form action={props.urls.index} method="GET" className="mb-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="grid grid-cols-1 items-end gap-4 sm:grid-cols-2 xl:grid-cols-4"><FormSelect label="Model" name="model" defaultValue={props.filters.model} options={ [['', 'All Models'], ...props.models.map((model) => [model.value, model.label])] } /><FormSelect label="Event" name="event" defaultValue={props.filters.event} options={ [['', 'All Events'], ...props.events.map((event) => [event, event.charAt(0).toUpperCase() + event.slice(1)])] } /><FormSelect label="User" name="user_id" defaultValue={props.filters.userId} options={ [['', 'All Users'], ...props.users.map((item) => [item.guid, item.name])] } /><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700"><Icon name="search" />Filter</Button></div></form>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="overflow-x-auto"><table className="w-full min-w-[1050px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400">{['Time', 'User', 'Model & ID', 'Event', 'Changes', 'IP / Agent'].map((label) => <th key={label} className="px-4 py-3">{label}</th>)}<th className="px-4 py-3 text-right">Action</th></tr></thead><tbody>{props.audits.length ? props.audits.map((audit) => <tr key={audit.id} className="border-b border-slate-100 last:border-0 align-top hover:bg-slate-50/70"><td className="whitespace-nowrap px-4 py-4 text-xs text-slate-600">{audit.time || '—'}</td><td className="px-4 py-4 text-sm font-medium text-slate-700">{audit.user}</td><td className="px-4 py-4"><p className="text-sm font-semibold text-slate-800">{audit.model}</p><p className="mt-1 font-mono text-[11px] text-slate-400">{audit.recordId.slice(0, 10)}{audit.recordId.length > 10 ? '…' : ''}</p></td><td className="px-4 py-4"><span className={`rounded-full px-3 py-1 text-xs font-semibold ${eventTone(audit.event)}`}>{audit.event}</span></td><td className="px-4 py-4">{audit.changes.length ? <div className="space-y-1">{audit.changes.map((change) => <p key={change.field} className="text-xs"><strong className="text-slate-600">{change.field}:</strong> {change.old != null && <del className="ml-1 text-red-700">{display(change.old)}</del>}{change.new != null && <span className="ml-1 text-green-800">{display(change.new)}</span>}</p>)}{audit.changeCount > 3 && <p className="text-xs text-slate-400">+{audit.changeCount - 3} more changes</p>}</div> : <span className="text-xs italic text-slate-400">No changes recorded</span>}</td><td className="max-w-[180px] px-4 py-4 text-xs text-slate-500"><p>{audit.ip || '—'}</p><p className="mt-1 truncate text-slate-400" title={audit.userAgent || ''}>{audit.userAgent || '—'}</p></td><td className="px-4 py-4 text-right"><a href={audit.detailUrl} className="rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-800">Detail</a></td></tr>) : <tr><td colSpan="7" className="px-5 py-12 text-center text-sm text-slate-500">No audit logs found.</td></tr>}</tbody></table></div>
            {pagination.total > 0 && <footer className="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 px-5 py-4"><p className="text-sm text-slate-500">Showing {pagination.from}–{pagination.to} of {pagination.total}</p>{pagination.links.length > 3 && <nav aria-label="Pagination" className="flex gap-1">{pagination.links.map((link, index) => <a key={`${link.label}-${index}`} href={link.url || undefined} className={`inline-flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-sm ${link.active ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100'}`}>{labelForPage(link.label)}</a>)}</nav>}</footer>}</section>
    </div>;
}

function AuditDetailPage({ props }) {
    const audit = props.audit;
    const show = (value) => value == null ? 'null' : typeof value === 'object' ? JSON.stringify(value, null, 2) : String(value);
    const badge = audit.event === 'created' ? 'bg-green-100 text-green-800' : audit.event === 'updated' ? 'bg-amber-100 text-amber-800' : audit.event === 'deleted' ? 'bg-red-100 text-red-800' : 'bg-slate-100 text-slate-700';
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}><header className="mb-6 flex items-center justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Audit Trail Detail</h2><p className="mt-1 text-[13px] text-slate-500">Complete information for this audit entry.</p></div><a href={props.urls.index} className="rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">Back to Logs</a></header>
        <section className="mb-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><h3 className="mb-4 text-base font-semibold text-slate-900">Event Information</h3><dl className="grid grid-cols-1 gap-4 sm:grid-cols-2">{[['Time', audit.time], ['User', audit.user], ['Model', audit.model], ['Record ID', audit.recordId], ['IP Address', audit.ip || '—'], ['User Agent', audit.userAgent || '—'], ['URL', audit.url || '—']].map(([label, value]) => <div key={label} className="min-w-0"><dt className="text-xs font-semibold uppercase tracking-wide text-slate-500">{label}</dt><dd className="mt-1 break-words text-sm text-slate-800">{value}</dd></div>)}<div><dt className="text-xs font-semibold uppercase tracking-wide text-slate-500">Event</dt><dd className="mt-2"><span className={`rounded-full px-3 py-1 text-xs font-semibold ${badge}`}>{audit.event}</span></dd></div></dl></section>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><header className="border-b border-slate-100 px-5 py-4"><h3 className="text-base font-semibold text-slate-900">Data Changes</h3></header>{props.changes.length ? <div className="overflow-x-auto"><table className="w-full min-w-[600px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wide text-slate-400">{['Field', 'Old Value', 'New Value'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}</tr></thead><tbody>{props.changes.map((change) => <tr key={change.field} className="border-b border-slate-100 last:border-0"><th className="bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-800">{change.field}</th><td className="px-5 py-3 text-sm text-red-700"><pre className="whitespace-pre-wrap break-words font-sans">{show(change.old)}</pre></td><td className="px-5 py-3 text-sm text-green-800"><pre className="whitespace-pre-wrap break-words font-sans">{show(change.new)}</pre></td></tr>)}</tbody></table></div> : <p className="px-5 py-12 text-center text-sm text-slate-500">No data changes recorded for this event.</p>}</section>
    </div>;
}

function UserListPage({ props }) {
    const pagination = props.pagination;
    const roleTone = (role) => role.toLowerCase() === 'admin' ? 'bg-blue-100 text-blue-800' : role.toLowerCase() === 'analis' ? 'bg-indigo-100 text-indigo-800' : role.toLowerCase() === 'superadmin' ? 'bg-red-100 text-red-800' : 'bg-slate-100 text-slate-700';
    const pageLabel = (label) => label.replace('&laquo; Previous', 'Previous').replace('Next &raquo;', 'Next');
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}><header className="mb-6 flex items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">User Management</h2><p className="mt-1 text-[13px] text-slate-500">Manage access, roles, and account status.</p></div><a href={props.urls.register} className="inline-flex min-h-10 items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"><Icon name="add" />Create User</a></header>
        <form action={props.urls.index} method="GET" className="mb-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="grid grid-cols-1 items-end gap-4 md:grid-cols-2 xl:grid-cols-4"><label className="relative block"><span className="sr-only">Search users</span><Icon name="search" className="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" /><input name="search" defaultValue={props.filters.search} placeholder="Username, name, or email" className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 pl-11 pr-4 text-sm outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" /></label><FormSelect label="Role" name="role" defaultValue={props.filters.role} options={ [['all', 'All Roles'], ['Admin', 'Admin'], ['Analis', 'Analis'], ['PIC', 'PIC'], ['superadmin', 'Superadmin']] } /><FormSelect label="Status" name="status" defaultValue={props.filters.status} options={ [['all', 'All Status'], ['active', 'Active'], ['inactive', 'Inactive']] } /><div className="flex gap-2"><Button type="submit" className="flex-1 bg-blue-600 text-white hover:bg-blue-700">Search</Button><a href={props.urls.index} className="inline-flex min-h-10 items-center rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">Reset</a></div></div></form>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="overflow-x-auto"><table className="w-full min-w-[920px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wide text-slate-400">{['#', 'Username', 'Name', 'Email', 'Role', 'Status'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}<th className="px-5 py-3 text-right">Actions</th></tr></thead><tbody>{props.users.length ? props.users.map((user) => <tr key={user.guid} className={`border-b border-slate-100 last:border-0 hover:bg-slate-50/70 ${user.active ? '' : 'opacity-60'}`}><td className="px-5 py-4 text-sm tabular-nums text-slate-400">{user.number}</td><td className="px-5 py-4 text-sm font-medium text-slate-900">{user.username}</td><td className="px-5 py-4 text-sm text-slate-700">{user.name}</td><td className="px-5 py-4 text-sm text-slate-500">{user.email.length > 30 ? `${user.email.slice(0, 30)}…` : user.email}</td><td className="px-5 py-4"><span className={`rounded-full px-3 py-1 text-xs font-semibold ${roleTone(user.role)}`}>{user.role}</span></td><td className="px-5 py-4"><form action={user.toggleUrl} method="POST" onSubmit={(event) => { if (!window.confirm(`${user.active ? 'Deactivate' : 'Activate'} this user?`)) event.preventDefault(); }}><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="_method" value="PATCH" /><button type="submit" className={`rounded-full px-3 py-1 text-xs font-semibold ${user.active ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600'}`}>{user.active ? 'Active' : 'Inactive'}</button></form></td><td className="px-5 py-4"><div className="flex justify-end gap-2"><a href={user.editUrl} title="Edit user" className="inline-flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-blue-800"><Icon name="edit" className="h-3.5 w-3.5" /></a><form action={user.deleteUrl} method="POST" onSubmit={(event) => { if (!window.confirm('Delete this user? This cannot be undone.')) event.preventDefault(); }}><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="_method" value="DELETE" /><button type="submit" title="Delete user" className="inline-flex h-8 w-8 items-center justify-center rounded-full bg-red-100 text-red-800"><Icon name="delete" className="h-3.5 w-3.5" /></button></form></div></td></tr>) : <tr><td colSpan="7" className="px-5 py-12 text-center text-sm text-slate-500">No users found. Adjust your filters or search term.</td></tr>}</tbody></table></div>
            {pagination.total > 0 && <footer className="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 px-5 py-4"><p className="text-sm text-slate-500">Showing {pagination.from}–{pagination.to} of {pagination.total}</p>{pagination.links.length > 3 && <nav aria-label="Pagination" className="flex gap-1">{pagination.links.map((link, index) => <a key={`${link.label}-${index}`} href={link.url || undefined} className={`inline-flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-sm ${link.active ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100'}`}>{pageLabel(link.label)}</a>)}</nav>}</footer>}</section>
    </div>;
}

function ReportLogbookPage({ props }) {
    const number = (value) => new Intl.NumberFormat('id-ID').format(Number(value || 0));
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}><header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Logbook Report</h2><p className="mt-1 text-[13px] text-slate-500">Filter and export reagent transaction history.</p></div><div className="flex gap-2"><a href={props.urls.pdf} target="_blank" rel="noreferrer" className="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">Generate PDF</a><a href={props.urls.excel} className="rounded-full bg-green-600 px-4 py-2 text-sm font-semibold text-white">Export Excel</a></div></header>
        <form action={props.urls.index} method="GET" className="mb-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4"><FormInput label="Start Date" name="start_date" type="date" defaultValue={props.filters.startDate} /><FormInput label="End Date" name="end_date" type="date" defaultValue={props.filters.endDate} /><FormSelect label="Reagent" name="reagen" defaultValue={props.filters.reagent} options={ [['', 'All Reagents'], ...props.reagents.map((item) => [item.catalog, `${item.name} (${item.catalog})`])] } /><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Apply Filter</Button></div></form>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="overflow-x-auto"><table className="w-full min-w-[760px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wide text-slate-400">{['Date', 'Reagent', 'Quantity Taken', 'User', 'Notes'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}</tr></thead><tbody>{props.rows.length ? props.rows.map((row, index) => <tr key={`${row.date}-${row.name}-${index}`} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="whitespace-nowrap px-5 py-4 text-sm text-slate-600">{row.date || '—'}</td><td className="px-5 py-4 text-sm font-medium text-slate-800">{row.name}</td><td className="px-5 py-4"><span className="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold tabular-nums text-green-800">{number(row.quantity)}</span></td><td className="px-5 py-4 text-sm text-slate-700">{row.user}</td><td className="max-w-xs truncate px-5 py-4 text-sm text-slate-500" title={row.note || ''}>{row.note || '—'}</td></tr>) : <tr><td colSpan="5" className="px-5 py-12 text-center text-sm text-slate-500">No records found for the selected filters.</td></tr>}</tbody></table></div></section>
    </div>;
}

function ReportReagentListPage({ props }) {
    const number = (value) => new Intl.NumberFormat('id-ID').format(Number(value || 0));
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}><header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Reagent List Report</h2><p className="mt-1 text-[13px] text-slate-500">Full reagent catalogue with current stock.</p></div><a href={props.urls.excel} className="inline-flex min-h-10 items-center gap-2 rounded-full bg-green-600 px-4 py-2 text-sm font-semibold text-white"><Icon name="add" />Export Excel</a></header>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><header className="flex items-center justify-between border-b border-slate-100 px-5 py-4"><h3 className="text-base font-semibold text-slate-900">Reagent List</h3><span className="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{props.rows.length} total</span></header><div className="overflow-x-auto"><table className="w-full min-w-[700px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wide text-slate-400">{['#', 'Catalog Number', 'Reagent Name', 'Brand', 'Pack Size', 'Current Stock'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}</tr></thead><tbody>{props.rows.length ? props.rows.map((row) => <tr key={row.catalog} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="px-5 py-4 text-sm tabular-nums text-slate-400">{row.number}</td><td className="px-5 py-4 font-mono text-xs text-slate-600">{row.catalog}</td><td className="px-5 py-4 text-sm font-semibold text-slate-800">{row.name}</td><td className="px-5 py-4 text-sm text-slate-600">{row.brand}</td><td className="px-5 py-4 text-sm text-slate-600">{row.packSize}</td><td className="px-5 py-4 text-right"><span className={`rounded-full px-3 py-1 text-xs font-semibold tabular-nums ${row.stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`}>{number(row.stock)}</span></td></tr>) : <tr><td colSpan="6" className="px-5 py-12 text-center text-sm text-slate-500">No reagent data found.</td></tr>}</tbody></table></div></section>
    </div>;
}

function ExpiredReportPage({ props }) {
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}><header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Expired Reagent Report</h2><p className="mt-1 text-[13px] text-slate-500">Expired stock and batches approaching expiry.</p></div><div className="flex gap-2"><a href={props.urls.pdf} target="_blank" rel="noreferrer" className="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">Generate PDF</a><a href={props.urls.excel} className="rounded-full bg-green-600 px-4 py-2 text-sm font-semibold text-white">Export Excel</a></div></header>
        <form action={props.urls.index} method="GET" className="mb-5 flex max-w-md flex-wrap items-end gap-3 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="min-w-[220px] flex-1"><FormSelect label="Status" name="expired_status" defaultValue={props.status} options={ [['', 'All Status'], ['expired', 'Expired'], ['near', 'Near Expiry']] } /></div><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Filter</Button></form>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="overflow-x-auto"><table className="w-full min-w-[760px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wide text-slate-400">{['Catalog', 'Reagent Name', 'Batch', 'Expiry Date', 'Status', 'Remaining'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}</tr></thead><tbody>{props.rows.length ? props.rows.map((row, index) => <tr key={`${row.catalog}-${row.batch}-${index}`} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="px-5 py-4 font-mono text-xs text-slate-600">{row.catalog}</td><td className="px-5 py-4 text-sm font-semibold text-slate-800">{row.name}</td><td className="px-5 py-4 text-sm text-slate-700">{row.batch}</td><td className="px-5 py-4 text-sm text-slate-700">{row.date}</td><td className="px-5 py-4"><span className={`rounded-full px-3 py-1 text-xs font-semibold ${row.expired ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800'}`}>{row.expired ? 'Expired' : 'Near Expiry'}</span></td><td className={`px-5 py-4 text-sm font-semibold tabular-nums ${row.expired ? 'text-red-700' : 'text-amber-700'}`}>{row.remainingDays} days</td></tr>) : <tr><td colSpan="6" className="px-5 py-12 text-center text-sm text-slate-500">No expired or near-expiry batches.</td></tr>}</tbody></table></div></section>
    </div>;
}

function ReportMonthlyPage({ props }) {
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const number = (value) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(Number(value || 0));
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}><header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Reagent In/Out & Stock Actual</h2><p className="mt-1 text-[13px] text-slate-500">Monthly reagent movement and actual stock for {props.year}.</p></div><div className="flex gap-2"><a href={props.urls.pdf} target="_blank" rel="noreferrer" className="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">Generate PDF</a><a href={props.urls.excel} className="rounded-full bg-green-600 px-4 py-2 text-sm font-semibold text-white">Export Excel</a></div></header>
        <form action={props.urls.index} method="GET" className="mb-5 flex max-w-sm items-end gap-3 rounded-[20px] border border-slate-200/70 bg-white p-4 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><FormSelect label="Year" name="year" defaultValue={props.year} options={props.years.map((year) => [year, String(year)])} /><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Show</Button></form>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="overflow-x-auto"><table className="border-collapse text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wide text-slate-500"><th rowSpan="2" className="sticky left-0 min-w-12 bg-slate-50 px-3 py-3">#</th><th rowSpan="2" className="sticky left-12 min-w-32 bg-slate-50 px-3 py-3">Catalog</th><th rowSpan="2" className="sticky left-44 min-w-48 bg-slate-50 px-3 py-3">Reagent</th>{months.map((month) => <th key={month} colSpan="3" className="min-w-36 border-l border-slate-100 bg-slate-50 px-2 py-3 text-center">{month}</th>)}</tr><tr className="border-b border-slate-100 text-[10px] font-bold uppercase text-slate-400">{months.flatMap((month) => ['In', 'Out', 'Stock'].map((label) => <th key={`${month}-${label}`} className="min-w-12 px-2 py-2 text-center">{label}</th>))}</tr></thead><tbody>{props.rows.length ? props.rows.map((row, index) => <tr key={`${row.catalog}-${index}`} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="sticky left-0 bg-white px-3 py-3 text-sm tabular-nums text-slate-400">{index + 1}</td><td className="sticky left-12 bg-white px-3 py-3 font-mono text-xs text-slate-600">{row.catalog}</td><td className="sticky left-44 bg-white px-3 py-3 text-sm font-medium text-slate-800">{row.name}</td>{row.months.map((month, index) => <React.Fragment key={`${row.catalog}-${index}`}><td className="min-w-12 bg-green-50 px-2 py-3 text-center text-xs tabular-nums text-green-800">{number(month.in)}</td><td className="min-w-12 bg-red-50 px-2 py-3 text-center text-xs tabular-nums text-red-800">{number(month.out)}</td><td className="min-w-12 px-2 py-3 text-center text-xs tabular-nums text-slate-700">{number(month.stock)}</td></React.Fragment>)}</tr>) : <tr><td colSpan="39" className="px-5 py-12 text-center text-sm text-slate-500">No monthly reagent data for {props.year}.</td></tr>}</tbody></table></div></section>
    </div>;
}

function ReportHistoricalPage({ props }) {
    const number = (value) => new Intl.NumberFormat('id-ID').format(Number(value || 0));
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}><header className="mb-6 flex flex-wrap items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Historical Report</h2><p className="mt-1 text-[13px] text-slate-500">Reagent receipt and usage transactions over time.</p></div><div className="flex gap-2"><a href={props.urls.pdf} target="_blank" rel="noreferrer" className="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">Generate PDF</a><a href={props.urls.excel} className="rounded-full bg-green-600 px-4 py-2 text-sm font-semibold text-white">Export Excel</a></div></header>
        <section className="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-2"><article className="rounded-[20px] border border-slate-200/70 bg-white p-4 shadow-sm"><p className="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Received</p><p className="mt-1 text-xl font-bold tabular-nums text-green-700">+{number(props.summary.total_in)}</p></article><article className="rounded-[20px] border border-slate-200/70 bg-white p-4 shadow-sm"><p className="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Used</p><p className="mt-1 text-xl font-bold tabular-nums text-red-700">-{number(props.summary.total_out)}</p></article></section>
        <form action={props.urls.index} method="GET" className="mb-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-sm"><div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4"><FormInput label="Start Date" name="start_date" type="date" defaultValue={props.filters.startDate} /><FormInput label="End Date" name="end_date" type="date" defaultValue={props.filters.endDate} /><FormSelect label="Reagent" name="reagen" defaultValue={props.filters.reagent} options={ [['', 'All Reagents'], ...props.reagents.map((item) => [item.guid, item.name])] } /><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Apply Filter</Button></div></form>
        <section className="mb-5 overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-sm"><header className="border-b border-slate-100 px-5 py-4"><h3 className="text-base font-semibold text-slate-900">Reagent Summary</h3></header><div className="overflow-x-auto"><table className="w-full min-w-[600px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wide text-slate-400">{['Catalog', 'Reagent', 'In', 'Out'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}</tr></thead><tbody>{props.summary.per_reagen.map((item) => <tr key={item.no_catalog} className="border-b border-slate-100 last:border-0"><td className="px-5 py-3 font-mono text-xs text-slate-600">{item.no_catalog}</td><td className="px-5 py-3 text-sm font-medium text-slate-800">{item.name}</td><td className="px-5 py-3 text-sm tabular-nums text-green-700">+{number(item.in)}</td><td className="px-5 py-3 text-sm tabular-nums text-red-700">-{number(item.out)}</td></tr>)}</tbody></table></div></section>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-sm"><header className="border-b border-slate-100 px-5 py-4"><h3 className="text-base font-semibold text-slate-900">Transactions</h3></header><div className="overflow-x-auto"><table className="w-full min-w-[760px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wide text-slate-400">{['Date', 'Type', 'Reagent', 'Quantity', 'Recorded By', 'Description'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}</tr></thead><tbody>{props.rows.length ? props.rows.map((row, index) => <tr key={`${row.date}-${row.name}-${index}`} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="whitespace-nowrap px-5 py-3 text-sm text-slate-600">{row.date}</td><td className="px-5 py-3"><span className={`rounded-full px-3 py-1 text-xs font-semibold ${row.type === 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`}>{row.type === 'in' ? 'In' : 'Out'}</span></td><td className="px-5 py-3 text-sm font-medium text-slate-800">{row.name}</td><td className="px-5 py-3 text-sm tabular-nums text-slate-700">{number(row.quantity)}</td><td className="px-5 py-3 text-sm text-slate-700">{row.user}</td><td className="px-5 py-3 text-sm text-slate-500">{row.description || '—'}</td></tr>) : <tr><td colSpan="6" className="px-5 py-12 text-center text-sm text-slate-500">No transactions for these filters.</td></tr>}</tbody></table></div></section>
    </div>;
}

function ReportAnnualPage({ props }) {
    const number = (value) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(Number(value || 0));
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}><header className="mb-6 flex items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Annual Reagent Usage Report</h2><p className="mt-1 text-[13px] text-slate-500">Signal words, hazard classes, and annual usage for {props.filters.year}.</p></div><a href={props.urls.index} className="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">Back to Reports</a></header>
        <form action={props.urls.index} method="GET" className="mb-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-sm"><div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4"><FormSelect label="Year" name="year" defaultValue={props.filters.year} options={props.years.map((year) => [year, String(year)])} /><FormSelect label="Signal Word" name="signal_word" defaultValue={props.filters.signalWord} options={ [['', 'All'], ['Danger', 'Danger'], ['Warning', 'Warning'], ['None', 'None']] } /><FormSelect label="Sort By" name="sort_by" defaultValue={props.filters.sortBy} options={ [['name', 'Name'], ['usage', 'Usage']] } /><FormSelect label="Direction" name="direction" defaultValue={props.filters.direction} options={ [['asc', 'Ascending'], ['desc', 'Descending']] } /><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Apply Filter</Button></div></form>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-sm"><div className="overflow-x-auto"><table className="w-full min-w-[760px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wide text-slate-400">{['Catalog', 'Reagent', 'Signal Word', 'Hazards', 'MSDS', `Usage ${props.filters.year}`].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}</tr></thead><tbody>{props.rows.length ? props.rows.map((row) => <tr key={row.guid} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="px-5 py-4 font-mono text-xs text-slate-600">{row.catalog}</td><td className="px-5 py-4"><p className="text-sm font-semibold text-slate-800">{row.name}</p><p className="mt-1 text-xs text-slate-500">{row.brand}</p></td><td className="px-5 py-4"><span className={`rounded-full px-3 py-1 text-xs font-semibold ${row.signalWord === 'Danger' ? 'bg-red-100 text-red-800' : row.signalWord === 'Warning' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700'}`}>{row.signalWord}</span></td><td className="px-5 py-4"><div className="flex flex-wrap gap-1">{row.hazards.length ? row.hazards.map((hazard) => <span key={hazard} className="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] text-slate-600">{hazard}</span>) : <span className="text-sm text-slate-400">—</span>}</div></td><td className="px-5 py-4">{row.msdsUrl ? <a href={row.msdsUrl} target="_blank" rel="noreferrer" className="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">Preview</a> : <span className="text-sm text-slate-400">—</span>}</td><td className="px-5 py-4 text-right text-sm font-semibold tabular-nums text-slate-800">{number(row.usage)}</td></tr>) : <tr><td colSpan="6" className="px-5 py-12 text-center text-sm text-slate-500">No reagent data for these filters.</td></tr>}</tbody></table></div></section>
    </div>;
}

function DashboardExpiredPage({ props }) {
    const pagination = props.pagination;
    const labelForPage = (label) => label.replace('&laquo; Previous', 'Previous').replace('Next &raquo;', 'Next');
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}><header className="mb-6 flex flex-wrap items-end justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Expired Reagents</h2><p className="mt-1 text-[13px] text-slate-500">Reagents expired or approaching their expiry date.</p></div><form action={props.urls.index} method="GET" className="flex w-full max-w-sm gap-2"><label className="relative min-w-0 flex-1"><span className="sr-only">Search reagents</span><Icon name="search" className="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" /><input type="search" name="search" defaultValue={props.search} placeholder="Search reagents" className="h-10 w-full rounded-full border border-slate-200 bg-white pl-11 pr-4 text-sm outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100" /></label><Button type="submit" className="bg-blue-600 text-white">Search</Button></form></header>
        <section className="overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><div className="overflow-x-auto"><table className="w-full min-w-[900px] text-left"><thead><tr className="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wide text-slate-400">{['#', 'Catalog', 'Name', 'Brand', 'Quantity', 'Expiry Date', 'Status'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}</tr></thead><tbody>{props.rows.length ? props.rows.map((row) => <tr key={`${row.catalog}-${row.number}`} className="border-b border-slate-100 last:border-0 hover:bg-slate-50/70"><td className="px-5 py-4 text-sm tabular-nums text-slate-400">{row.number}</td><td className="px-5 py-4 font-mono text-xs text-slate-600">{row.catalog}</td><td className="px-5 py-4 text-sm font-semibold text-slate-800">{row.name}</td><td className="px-5 py-4 text-sm text-slate-600">{row.brand}</td><td className="px-5 py-4"><span className={`rounded-full px-3 py-1 text-xs font-semibold tabular-nums ${row.quantity <= 5 ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800'}`}>{row.quantity} units</span></td><td className="px-5 py-4 text-sm text-slate-700">{row.date}</td><td className="px-5 py-4"><span className={`rounded-full px-3 py-1 text-xs font-semibold ${row.days < 0 ? 'bg-red-100 text-red-800' : row.days <= 30 ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800'}`}>{row.status} · {Math.abs(row.days)} days {row.days < 0 ? 'ago' : 'left'}</span></td></tr>) : <tr><td colSpan="7" className="px-5 py-12 text-center text-sm text-slate-500">No expired or near-expiry reagents.</td></tr>}</tbody></table></div>{pagination.total > 0 && <footer className="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 px-5 py-4"><p className="text-sm text-slate-500">Showing {pagination.from}–{pagination.to} of {pagination.total}</p>{pagination.links.length > 3 && <nav aria-label="Pagination" className="flex gap-1">{pagination.links.map((link, index) => <a key={`${link.label}-${index}`} href={link.url || undefined} className={`inline-flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-sm ${link.active ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100'}`}>{labelForPage(link.label)}</a>)}</nav>}</footer>}</section>
    </div>;
}

function ProfileSettingsPage({ props }) {
    const { profile, errors } = props;
    return <div className="bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}><header className="mb-6"><h2 className="text-2xl font-bold text-slate-900">Profile Settings</h2><p className="mt-1 text-[13px] text-slate-500">Update account information and password.</p></header>
        {Object.keys(errors).length > 0 && <div role="alert" className="mb-5 rounded-[20px] border border-red-200 bg-red-50 p-4 text-sm text-red-800">{Object.values(errors).flat().map((message, index) => <p key={`${message}-${index}`}>{message}</p>)}</div>}
        <div className="grid grid-cols-1 gap-5 xl:grid-cols-3"><form action={props.urls.update} method="POST" className="space-y-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] sm:p-6 xl:col-span-2"><input type="hidden" name="_token" value={props.csrfToken} /><section><h3 className="mb-4 text-base font-semibold text-slate-900">Basic Information</h3><div className="grid grid-cols-1 gap-4 sm:grid-cols-2"><FormInput label="Full Name" name="name" defaultValue={profile.name} required error={errors.name?.[0]} /><FormInput label="Email Address" name="email" type="email" defaultValue={profile.email} required error={errors.email?.[0]} /><label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Username</span><input value={profile.username} disabled className="h-11 w-full rounded-full border border-slate-200 bg-slate-100 px-4 text-sm text-slate-500" /></label><div><span className="mb-2 block text-sm font-semibold text-slate-700">Role</span><span className="inline-flex h-11 items-center rounded-full bg-blue-100 px-4 text-sm font-semibold text-blue-800">{profile.role}</span></div></div></section>
            <section className="border-t border-slate-100 pt-5"><h3 className="text-base font-semibold text-slate-900">Change Password</h3><p className="mt-1 text-xs text-slate-500">Leave the password fields empty to keep your current password.</p><div className="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2"><label className="block sm:col-span-2"><span className="mb-2 block text-sm font-semibold text-slate-700">Current Password</span><input type="password" name="current_password" autoComplete="current-password" className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm" />{errors.current_password?.[0] && <span className="mt-1 block text-sm text-red-600">{errors.current_password[0]}</span>}</label><label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">New Password</span><input type="password" name="new_password" autoComplete="new-password" className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm" />{errors.new_password?.[0] && <span className="mt-1 block text-sm text-red-600">{errors.new_password[0]}</span>}</label><label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Confirm New Password</span><input type="password" name="new_password_confirmation" autoComplete="new-password" className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm" /></label></div></section><footer className="flex justify-end border-t border-slate-100 pt-5"><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Save Changes</Button></footer></form>
            <aside className="space-y-4"><section className="rounded-[20px] border border-blue-100 bg-blue-50 p-5"><h3 className="text-sm font-semibold text-blue-900">Account Security</h3><ul className="mt-3 list-inside list-disc space-y-2 text-xs leading-5 text-blue-800"><li>Use a strong password with at least 8 characters.</li><li>Change your password regularly.</li><li>Keep your email address active for notifications.</li></ul></section><section className="rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-sm"><p className="text-xs text-slate-500">Current Role</p><p className="mt-1 text-sm font-semibold text-slate-900">{profile.role}</p></section></aside>
        </div>
    </div>;
}

function AuthPage({ props }) {
    const login = props.mode === 'login';
    const guest = props.mode === 'guest-register';
    const registration = props.mode === 'register' || guest;
    const forgot = props.mode === 'forgot';
    const reset = props.mode === 'reset';
    const title = login ? 'Welcome back' : guest ? 'Create your account' : props.mode === 'register' ? 'Register new user' : forgot ? 'Forgot password' : 'Reset password';
    const description = login ? 'Sign in to your Rhinedottir workspace.' : guest ? 'Create an analyst account to continue.' : props.mode === 'register' ? 'Create an account and assign an access role.' : forgot ? 'Enter your email and we will send a reset link.' : 'Choose a new password for your account.';
    const errors = Object.values(props.errors || {}).flat();
    return <main className="flex min-h-screen items-center justify-center bg-[#F8FAFC] p-4" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <div className="grid w-full max-w-5xl overflow-hidden rounded-[24px] border border-slate-200/70 bg-white shadow-[0_20px_60px_rgba(15,23,42,0.12)] lg:grid-cols-[0.9fr_1.1fr]">
            <aside className="relative hidden min-h-[620px] flex-col justify-between overflow-hidden bg-[#0F172A] p-10 text-white lg:flex"><div className="absolute inset-0 opacity-30" style={{ backgroundImage: 'linear-gradient(135deg, transparent 30%, rgba(37,99,235,.35)), radial-gradient(ellipse at 80% 20%, rgba(5,150,105,.28), transparent 45%)' }} /><div className="relative"><span className="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/10 font-bold">R</span><p className="mt-8 text-sm font-semibold text-slate-300">Rhinedottir Lab</p><h1 className="mt-3 max-w-sm text-3xl font-bold leading-tight">Reagent operations, in clear view.</h1></div><p className="relative text-xs text-slate-400">Inventory · Safety · Traceability</p></aside>
            <section className="p-6 sm:p-10"><div className="mx-auto max-w-md"><div className="mb-7 lg:hidden"><span className="flex h-10 w-10 items-center justify-center rounded-xl bg-[#0F172A] font-bold text-white">R</span></div><h2 className="text-2xl font-bold text-slate-900">{title}</h2><p className="mt-1 text-sm text-slate-500">{description}</p>
                {(props.error || errors.length > 0 || props.status) && <div role="alert" className={`mt-5 rounded-2xl border p-4 text-sm ${props.status ? 'border-green-200 bg-green-50 text-green-800' : 'border-red-200 bg-red-50 text-red-800'}`}>{props.status || props.error || errors.map((message, index) => <p key={`${message}-${index}`}>{message}</p>)}</div>}
                <form action={login ? props.urls.login : props.urls.submit} method="POST" className="mt-7 space-y-4"><input type="hidden" name="_token" value={props.csrfToken} />{reset && <input type="hidden" name="token" value={props.token} />}
                    {registration && <><AuthField label="Full Name" name="name" required defaultValue={props.values.name} error={props.errors?.name?.[0]} /><AuthField label="Username" name="username" required defaultValue={props.values.username} error={props.errors?.username?.[0]} /><AuthField label="Email" name="email" type="email" required defaultValue={props.values.email} error={props.errors?.email?.[0]} /></>}
                    {login ? <AuthField label="Username or Email" name="username" required autoFocus defaultValue={props.values.username} error={props.errors?.username?.[0]} /> : null}
                    {(forgot || reset) && <AuthField label="Email" name="email" type="email" required autoFocus defaultValue={props.values.email} error={props.errors?.email?.[0]} />}
                    {registration && !guest && <label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Role *</span><select name="role" required defaultValue={props.values.role} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100"><option value="">Select a role</option>{props.roles.map((role) => <option key={role} value={role}>{role}</option>)}</select>{props.errors?.role?.[0] && <span className="mt-1 block text-sm text-red-600">{props.errors.role[0]}</span>}</label>}
                    {guest && <input type="hidden" name="role" value="Analis" />}
                    {(login || registration || reset) && <AuthField label={reset ? 'New Password' : 'Password'} name="password" type="password" required autoComplete={login ? 'current-password' : 'new-password'} error={props.errors?.password?.[0]} />}
                    {registration && <AuthField label="Confirm Password" name="repassword" type="password" required autoComplete="new-password" error={props.errors?.repassword?.[0]} />}
                    {reset && <AuthField label="Confirm New Password" name="password_confirmation" type="password" required autoComplete="new-password" error={props.errors?.password_confirmation?.[0]} />}
                    <Button type="submit" className="mt-2 w-full bg-blue-600 py-3 text-white shadow-sm hover:bg-blue-700">{login ? 'Sign in' : registration ? 'Create account' : forgot ? 'Send Reset Link' : 'Reset Password'}</Button>
                </form>
                {login && <div className="mt-5"><a href={props.urls.sso} className="inline-flex min-h-11 w-full items-center justify-center rounded-full border border-slate-200 bg-slate-50 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-100">Login with QC SSO</a></div>}
                <div className="mt-6 flex flex-wrap justify-center gap-x-3 gap-y-2 border-t border-slate-100 pt-5 text-sm text-slate-500">{login ? <><a href={props.urls.forgot} className="font-medium text-blue-700 hover:text-blue-800">Forgot password?</a><span>·</span><a href={props.urls.register} className="font-medium text-blue-700 hover:text-blue-800">Register</a><span>·</span><a href={props.urls.guest} className="font-medium text-blue-700 hover:text-blue-800">View as Guest</a></> : <a href={props.urls.login} className="font-medium text-blue-700 hover:text-blue-800">Back to login</a>}</div>
            </div></section>
        </div>
    </main>;
}

function AuthField({ label, name, type = 'text', defaultValue, required, autoFocus, autoComplete, error }) {
    return <label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">{label}{required && ' *'}</span><input type={type} name={name} defaultValue={defaultValue} required={required} autoFocus={autoFocus} autoComplete={autoComplete} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm text-slate-900 outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" />{error && <span className="mt-1 block text-sm text-red-600">{error}</span>}</label>;
}

function UserEditPage({ props }) {
    const { profile, errors } = props;
    return <div className="mx-auto max-w-4xl bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}><header className="mb-6 flex items-center justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Edit User</h2><p className="mt-1 text-[13px] text-slate-500">Update account information and access.</p></div><a href={props.urls.back} className="rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">Back</a></header>
        {(props.error || Object.keys(errors).length > 0) && <div role="alert" className="mb-5 rounded-[20px] border border-red-200 bg-red-50 p-4 text-sm text-red-800">{props.error || Object.values(errors).flat().map((message, index) => <p key={`${message}-${index}`}>{message}</p>)}</div>}
        <form action={props.urls.update} method="POST" className="space-y-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] sm:p-6"><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="_method" value="PUT" />
            <section><h3 className="mb-4 text-base font-semibold text-slate-900">Account Information</h3><div className="grid grid-cols-1 gap-4 sm:grid-cols-2"><FormInput label="Name" name="name" defaultValue={profile.name} required error={errors.name?.[0]} /><FormInput label="Username" name="username" defaultValue={profile.username} required error={errors.username?.[0]} /><FormInput label="Email" name="email" type="email" defaultValue={profile.email} required error={errors.email?.[0]} /><label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Organization</span><input value={profile.organization} disabled className="h-11 w-full rounded-full border border-slate-200 bg-slate-100 px-4 text-sm text-slate-500" /><span className="mt-1 block text-xs text-slate-400">Organization assignment is managed by the system.</span></label></div></section>
            <section className="border-t border-slate-100 pt-5"><h3 className="text-base font-semibold text-slate-900">Change Password</h3><p className="mt-1 text-xs text-slate-500">Leave blank to keep the current password.</p><div className="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2"><label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">New Password</span><input type="password" name="password" autoComplete="new-password" className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm" />{errors.password?.[0] && <span className="mt-1 block text-sm text-red-600">{errors.password[0]}</span>}</label><label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Confirm Password</span><input type="password" name="password_confirmation" autoComplete="new-password" className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm" /></label></div></section>
            {props.canChangeRole && <section className="border-t border-slate-100 pt-5"><FormSelect label="Role" name="role" required defaultValue={profile.role} options={props.roles.map((role) => [role, role])} error={errors.role?.[0]} /></section>}
            <section className="border-t border-slate-100 pt-5"><label className="inline-flex items-center gap-3 rounded-full bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700"><input type="checkbox" name="is_active" value="1" defaultChecked={profile.active} className="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" />Active Status</label></section>
            <footer className="flex justify-end border-t border-slate-100 pt-5"><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Update User</Button></footer>
        </form>
    </div>;
}

function StockAdjustmentPage({ props }) {
    const [month, setMonth] = useState(String(props.old.month));
    const [year, setYear] = useState(String(props.old.year));
    const [count, setCount] = useState(String(props.old.count));
    const [reagent, setReagent] = useState(props.old.reagent || '');
    const [excludedUsers, setExcludedUsers] = useState(props.old.excludedUsers || []);
    const [excludedDates, setExcludedDates] = useState((props.old.excludedDates || '').split(',').map((date) => date.trim()).filter(Boolean));
    const [newExcludedDate, setNewExcludedDate] = useState('');
    const [summary, setSummary] = useState([]);
    const [summaryLoading, setSummaryLoading] = useState(false);
    const [preview, setPreview] = useState(null);
    const [previewLoading, setPreviewLoading] = useState(false);
    const [error, setError] = useState('');
    const number = (value) => new Intl.NumberFormat('id-ID').format(Number(value || 0));

    useEffect(() => {
        let active = true;
        setSummaryLoading(true);
        fetch(`${props.urls.summary}?month=${month}&year=${year}`, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then((response) => response.json())
            .then((items) => { if (active) setSummary(items); })
            .catch(() => { if (active) setSummary([]); })
            .finally(() => { if (active) setSummaryLoading(false); });
        return () => { active = false; };
    }, [month, year, props.urls.summary]);

    function toggleExcludedUser(guid) {
        setExcludedUsers((current) => current.includes(guid) ? current.filter((item) => item !== guid) : [...current, guid]);
    }

    function addExcludedDate() {
        if (newExcludedDate && !excludedDates.includes(newExcludedDate)) setExcludedDates((current) => [...current, newExcludedDate].sort());
        setNewExcludedDate('');
    }

    async function generatePreview() {
        setPreviewLoading(true);
        setError('');
        setPreview(null);
        try {
            const response = await fetch(props.urls.preview, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': props.csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ reagen_guid: reagent || null, month, year, count, excluded_dates: excludedDates.join(','), excluded_users: excludedUsers }),
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.error || result.message || 'Unable to generate preview.');
            setPreview(result);
        } catch (requestError) {
            setError(requestError.message);
        } finally {
            setPreviewLoading(false);
        }
    }

    async function confirmSave(event) {
        event.preventDefault();
        const form = event.currentTarget;
        const result = window.Swal ? await window.Swal.fire({ title: 'Save stock adjustment?', text: `${preview?.length || 0} records will change stock and create permanent logbook entries.`, icon: 'warning', showCancelButton: true, confirmButtonColor: '#2563EB', cancelButtonColor: '#64748B', customClass: { popup: 'rounded-[20px]' } }) : { isConfirmed: window.confirm('Save these records and adjust stock?') };
        if (result.isConfirmed) form.submit();
    }

    return <div className="mx-auto max-w-6xl bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}>
        <header className="mb-6 flex items-start justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Stock Adjustment</h2><p className="mt-1 text-[13px] text-slate-500">Preview randomized usage before applying inventory changes.</p></div><a href={props.urls.index} className="rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">Back to Stock Opname</a></header>
        <section className="rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)] sm:p-6"><header className="mb-5"><h3 className="text-base font-semibold text-slate-900">Generation Settings</h3><p className="mt-1 text-xs text-slate-500">Configure the period, reagent, users, and excluded dates.</p></header><div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <label className="block sm:col-span-2"><span className="mb-2 block text-sm font-semibold text-slate-700">Reagent (optional)</span><select value={reagent} onChange={(event) => setReagent(event.target.value)} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm"><option value="">All reagents with stock</option>{props.reagents.map((item) => <option key={item.guid} value={item.guid}>{item.catalog} · {item.name} ({item.stock} available)</option>)}</select></label>
            <FormSelect label="Target Month" name="month" value={month} onChange={setMonth} required options={Array.from({ length: 12 }, (_, index) => [String(index + 1), new Intl.DateTimeFormat('en', { month: 'long' }).format(new Date(2020, index, 1))])} />
            <FormSelect label="Target Year" name="year" value={year} onChange={setYear} required options={Array.from({ length: 4 }, (_, index) => { const value = String(new Date().getFullYear() - 2 + index); return [value, value]; })} />
            <label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Number of Records</span><input type="number" min="1" max="100" value={count} onChange={(event) => setCount(event.target.value)} className="h-11 w-full rounded-full border border-slate-200 bg-slate-50 px-4 text-sm tabular-nums" /><span className="mt-1 block text-xs text-slate-500">Recommended: 10–30 per month.</span></label>
            <div className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Excluded Dates</span><div className="flex gap-2"><input type="date" value={newExcludedDate} onChange={(event) => setNewExcludedDate(event.target.value)} className="h-11 min-w-0 flex-1 rounded-full border border-slate-200 bg-slate-50 px-3 text-sm" /><Button type="button" onClick={addExcludedDate} className="bg-slate-100 px-3 text-slate-700">Add</Button></div><div className="mt-2 flex flex-wrap gap-2">{excludedDates.map((date) => <button type="button" key={date} onClick={() => setExcludedDates((current) => current.filter((item) => item !== date))} className="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800">{date} ×</button>)}</div><span className="mt-1 block text-xs text-slate-500">Weekends are skipped automatically.</span></div>
            <fieldset className="sm:col-span-2"><legend className="mb-2 text-sm font-semibold text-slate-700">Excluded Analysts</legend><div className="grid max-h-56 grid-cols-1 gap-2 overflow-y-auto rounded-2xl border border-slate-100 bg-slate-50 p-3 sm:grid-cols-2 lg:grid-cols-3">{props.users.map((user) => <label key={user.guid} className="flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-xs text-slate-700"><input type="checkbox" checked={excludedUsers.includes(user.guid)} onChange={() => toggleExcludedUser(user.guid)} className="rounded border-slate-300 text-blue-600" /><span><strong>{user.name}</strong><span className="ml-1 text-slate-400">@{user.username}</span></span></label>)}</div><span className="mt-1 block text-xs text-slate-500">Selected analysts will not be assigned usage logs.</span></fieldset>
        </div><div className="mt-5 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900"><strong>Important:</strong> Confirming this preview decreases actual stock and creates permanent logbook records.</div><div className="mt-5 flex justify-end"><Button type="button" onClick={generatePreview} disabled={previewLoading} className="bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-60">{previewLoading ? 'Generating preview…' : 'Generate Preview Logs'}</Button></div>{error && <p role="alert" className="mt-3 text-sm text-red-700">{error}</p>}</section>
        <section className="mt-5 overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><header className="flex items-center justify-between border-b border-slate-100 px-5 py-4"><h3 className="text-sm font-semibold text-slate-900">Stock Context for Selected Period</h3>{summaryLoading && <span className="text-xs text-slate-400">Loading…</span>}</header><div className="max-h-72 overflow-auto"><table className="w-full min-w-[500px] text-left"><thead className="sticky top-0 bg-slate-50"><tr className="text-[11px] font-bold uppercase tracking-wide text-slate-400">{['Reagent', 'In', 'Out', 'Actual Stock'].map((label) => <th key={label} className="px-4 py-2">{label}</th>)}</tr></thead><tbody>{summary.length ? summary.map((item) => <tr key={item.id} className="border-b border-slate-100"><td className="px-4 py-2 text-sm font-medium text-slate-700">{item.reagen?.nameReagen || 'Unknown'}<span className="block font-mono text-[10px] text-slate-400">{item.noCatalog}</span></td><td className="px-4 py-2 text-center text-sm font-semibold tabular-nums text-green-700">{item.quantity_in}</td><td className="px-4 py-2 text-center text-sm font-semibold tabular-nums text-red-700">{item.quantity_out}</td><td className="px-4 py-2 text-center text-sm font-semibold tabular-nums text-slate-800">{item.quantity_actual}</td></tr>) : <tr><td colSpan="4" className="px-4 py-8 text-center text-sm text-slate-400">{summaryLoading ? 'Loading stock summary…' : 'No stock history for this period.'}</td></tr>}</tbody></table></div></section>
        {preview && <section className="mt-5 overflow-hidden rounded-[20px] border border-slate-200/70 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><header className="flex items-center justify-between border-b border-slate-100 bg-blue-50/50 px-5 py-4"><div><h3 className="text-base font-semibold text-slate-900">Preview Generated Logs</h3><p className="mt-1 text-xs text-slate-500">Review the simulated entries before saving.</p></div><span className="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">{preview.length} records</span></header><div className="max-h-96 overflow-auto"><table className="w-full min-w-[700px] text-left"><thead className="sticky top-0 bg-slate-50"><tr className="text-[11px] font-bold uppercase tracking-wide text-slate-400">{['Date & Time', 'Reagent', 'Catalog', 'Analyst', 'Qty'].map((label) => <th key={label} className="px-5 py-3">{label}</th>)}</tr></thead><tbody>{preview.map((item, index) => <tr key={`${item.reagen_guid}-${item.date}-${index}`} className="border-b border-slate-100"><td className="px-5 py-3 text-sm text-slate-700">{new Date(item.date).toLocaleString()}</td><td className="px-5 py-3 text-sm font-medium text-slate-800">{item.reagen_name}</td><td className="px-5 py-3 font-mono text-xs text-slate-500">{item.noCatalog}</td><td className="px-5 py-3 text-sm text-slate-700">{item.user_name} <span className="text-xs text-slate-400">@{item.user_username}</span></td><td className="px-5 py-3 text-center text-xs font-semibold text-amber-800">1</td></tr>)}</tbody></table></div><form action={props.urls.process} method="POST" onSubmit={confirmSave} className="flex gap-3 border-t border-slate-100 bg-slate-50 p-5"><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="month" value={month} /><input type="hidden" name="year" value={year} /><input type="hidden" name="logs" value={JSON.stringify(preview)} /><Button type="button" onClick={() => setPreview(null)} className="bg-white text-slate-700">Cancel Preview</Button><Button type="submit" className="flex-1 bg-green-600 text-white hover:bg-green-700">Confirm & Save to Database</Button></form></section>}
    </div>;
}

function QrCodeTakePage({ props }) {
    return <div className="mx-auto max-w-3xl bg-[#F8FAFC] p-4 text-slate-800 sm:p-6 lg:p-8" style={{ fontFamily: 'Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif' }}><header className="mb-6 flex items-center justify-between gap-4"><div><h2 className="text-2xl font-bold text-slate-900">Record Usage</h2><p className="mt-1 text-[13px] text-slate-500">Record one unit from the scanned reagent batch.</p></div><a href={props.urls.back} className="rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">Back</a></header>
        <section className="mb-5 rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><h3 className="mb-3 text-base font-semibold text-slate-900">Reagent Information</h3><dl className="grid grid-cols-1 gap-4 sm:grid-cols-2">{[['Catalog Number', props.stock.catalog], ['Reagent Name', props.stock.name], ['Brand', props.stock.brand], ['Available Stock', props.stock.quantity], ['Batch Number', props.stock.batch], ['Expiry Date', props.stock.expiredDate]].map(([label, value]) => <div key={label}><dt className="text-xs font-semibold uppercase tracking-wide text-slate-500">{label}</dt><dd className="mt-1 text-sm font-medium tabular-nums text-slate-800">{value || '—'}</dd></div>)}</dl></section>
        <form action={props.urls.submit} method="POST" className="rounded-[20px] border border-slate-200/70 bg-white p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04),0_1px_3px_rgba(15,23,42,0.02)]"><input type="hidden" name="_token" value={props.csrfToken} /><input type="hidden" name="noCatalog" value={props.stock.catalog} /><input type="hidden" name="user_id" value={props.userId || ''} /><input type="hidden" name="quantity_taken" value="1" /><input type="hidden" name="batch" value={props.stock.batch} /><label className="block"><span className="mb-2 block text-sm font-semibold text-slate-700">Notes</span><textarea name="note" rows="3" placeholder="Optional remarks about this usage" className="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100" /></label><footer className="mt-5 flex justify-end"><Button type="submit" className="bg-blue-600 text-white hover:bg-blue-700">Submit Record</Button></footer></form>
    </div>;
}

function ReactPage({ props }) {
    if (props.pageType === 'auth') return <AuthPage props={props} />;
    let page;
    if (props.pageType === 'stock-add') page = <StockAddPage props={props} />;
    else if (props.pageType === 'stock-history') page = <StockHistoryPage props={props} />;
    else if (props.pageType === 'reagent-form') page = <ReagentFormPage props={props} />;
    else if (props.pageType === 'reagent-detail') page = <ReagentDetailPage props={props} />;
    else if (props.pageType === 'order-list') page = <OrderListPage props={props} />;
    else if (props.pageType === 'logbook-list') page = <LogbookListPage props={props} />;
    else if (props.pageType === 'order-form') page = <OrderFormPage props={props} />;
    else if (props.pageType === 'order-detail') page = <OrderDetailPage props={props} />;
    else if (props.pageType === 'logbook-take') page = <LogbookTakePage props={props} />;
    else if (props.pageType === 'logbook-history') page = <LogbookHistoryPage props={props} />;
    else if (props.pageType === 'stock-opname-list') page = <StockOpnameListPage props={props} />;
    else if (props.pageType === 'stock-opname-detail') page = <StockOpnameDetailPage props={props} />;
    else if (props.pageType === 'report-index') page = <ReportIndexPage props={props} />;
    else if (props.pageType === 'dashboard') page = <DashboardPage props={props} />;
    else if (props.pageType === 'master-data') page = <MasterDataPage props={props} />;
    else if (props.pageType === 'storage-list') page = <StorageLocationPage props={props} />;
    else if (props.pageType === 'msds-list') page = <MsdsListPage props={props} />;
    else if (props.pageType === 'msds-upload') page = <MsdsUploadPage props={props} />;
    else if (props.pageType === 'msds-manage') page = <MsdsManagePage props={props} />;
    else if (props.pageType === 'audit-list') page = <AuditListPage props={props} />;
    else if (props.pageType === 'audit-detail') page = <AuditDetailPage props={props} />;
    else if (props.pageType === 'user-list') page = <UserListPage props={props} />;
    else if (props.pageType === 'report-logbook') page = <ReportLogbookPage props={props} />;
    else if (props.pageType === 'report-reagen-list') page = <ReportReagentListPage props={props} />;
    else if (props.pageType === 'report-expired') page = <ExpiredReportPage props={props} />;
    else if (props.pageType === 'report-monthly') page = <ReportMonthlyPage props={props} />;
    else if (props.pageType === 'report-historical') page = <ReportHistoricalPage props={props} />;
    else if (props.pageType === 'report-annual') page = <ReportAnnualPage props={props} />;
    else if (props.pageType === 'dashboard-expired') page = <DashboardExpiredPage props={props} />;
    else if (props.pageType === 'profile-settings') page = <ProfileSettingsPage props={props} />;
    else if (props.pageType === 'user-edit') page = <UserEditPage props={props} />;
    else if (props.pageType === 'stock-adjustment') page = <StockAdjustmentPage props={props} />;
    else if (props.pageType === 'logbook-qrcode') page = <QrCodeTakePage props={props} />;
    else page = <InventoryPage props={props} />;
    return <AppShell props={props}>{page}</AppShell>;
}

const rootElement = document.getElementById('react-app-root');
const propsElement = document.getElementById('react-app-props');

if (rootElement && propsElement) {
    const props = JSON.parse(propsElement.textContent);
    window.managementStockProps = props;
    createRoot(rootElement).render(<ReactPage props={props} />);
}