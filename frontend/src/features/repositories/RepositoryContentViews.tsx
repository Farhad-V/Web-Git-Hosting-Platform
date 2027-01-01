import { ArrowLeft, ChevronRight, FileCode2, Folder, GitCommitHorizontal, Home } from 'lucide-react'
import type { RepositoryTreeEntry } from '../../types/repository-browser'
import { EmptyState, ErrorState, LoadingState } from './RepositoryBrowserFeedback'

function formatFileSize(value: number | null): string {
  if (value === null) return '—'
  if (value < 1024) return `${value} B`
  if (value < 1024 * 1024) return `${(value / 1024).toFixed(1)} KB`

  return `${(value / (1024 * 1024)).toFixed(1)} MB`
}

interface RepositoryPathProps {
  segments: string[]
  onOpenDirectory: (path: string) => void
  onOpenBreadcrumb: (index: number) => void
}

export function RepositoryPath({
  segments,
  onOpenDirectory,
  onOpenBreadcrumb,
}: RepositoryPathProps) {
  return (
    <div className="flex flex-col gap-3 border-b border-[var(--border)] p-4 sm:flex-row sm:items-center">
      <nav
        aria-label="Repository path"
        className="flex min-w-0 flex-1 items-center gap-1 overflow-x-auto text-sm"
      >
        <button
          aria-label="Repository root"
          className="inline-flex shrink-0 items-center gap-1 rounded-md px-2 py-1.5 text-[var(--muted)] transition hover:bg-[var(--subtle)] hover:text-[var(--text)]"
          onClick={() => onOpenDirectory('')}
          type="button"
        >
          <Home aria-hidden="true" className="size-4" />
        </button>
        {segments.map((segment, index) => (
          <span className="flex items-center gap-1" key={`${segment}-${index}`}>
            <ChevronRight aria-hidden="true" className="size-4 shrink-0 text-[var(--muted)]" />
            <button
              className="max-w-48 truncate rounded-md px-2 py-1.5 text-[var(--muted)] transition hover:bg-[var(--subtle)] hover:text-[var(--text)]"
              onClick={() => onOpenBreadcrumb(index)}
              title={segment}
              type="button"
            >
              {segment}
            </button>
          </span>
        ))}
      </nav>
    </div>
  )
}

interface TreeViewerProps {
  tree: RepositoryTreeEntry[]
  isPending: boolean
  isError: boolean
  error: unknown
  onOpenDirectory: (path: string) => void
  onOpenFile: (path: string) => void
}

export function TreeViewer({
  tree,
  isPending,
  isError,
  error,
  onOpenDirectory,
  onOpenFile,
}: TreeViewerProps) {
  if (isPending) {
    return <LoadingState message="Loading repository files..." />
  }

  if (isError) {
    return <ErrorState error={error} fallback="The repository directory could not be loaded." />
  }

  if (tree.length === 0) {
    return <EmptyState message="This directory contains no files." />
  }

  return (
    <div className="divide-y divide-white/10">
      {tree.map((entry) => {
        const isDirectory = entry.type === 'directory'
        const isSubmodule = entry.type === 'submodule'
        const isBrowsable = !isSubmodule

        function openEntry(): void {
          if (isDirectory) {
            onOpenDirectory(entry.path)
            return
          }
          if (entry.type === 'file') {
            onOpenFile(entry.path)
          }
        }

        return (
          <button
            className="flex w-full items-center gap-3 px-5 py-3.5 text-left transition enabled:hover:bg-[var(--subtle)] disabled:cursor-default"
            disabled={!isBrowsable}
            key={`${entry.path}-${entry.object_id}`}
            onClick={openEntry}
            type="button"
          >
            {isDirectory ? (
              <Folder aria-hidden="true" className="size-5 shrink-0 text-[var(--accent)]" />
            ) : isSubmodule ? (
              <GitCommitHorizontal aria-hidden="true" className="size-5 shrink-0 text-[var(--muted)]" />
            ) : (
              <FileCode2 aria-hidden="true" className="size-5 shrink-0 text-[var(--muted)]" />
            )}

            <span className="min-w-0 flex-1 truncate text-sm font-medium text-[var(--text)]">
              {entry.name}
            </span>
            <span className="shrink-0 text-xs text-[var(--muted)]">
              {isDirectory ? 'Directory' : isSubmodule ? 'Submodule' : formatFileSize(entry.size)}
            </span>
            {isBrowsable && (
              <ChevronRight aria-hidden="true" className="size-4 shrink-0 text-[var(--muted)]" />
            )}
          </button>
        )
      })}
    </div>
  )
}

interface FileViewerProps {
  filePath: string
  size: number | null
  isPending: boolean
  isError: boolean
  error: unknown
  onBack: () => void
  children: string
}

export function FileViewer({
  filePath,
  size,
  isPending,
  isError,
  error,
  onBack,
  children,
}: FileViewerProps) {
  return (
    <div>
      <header className="flex items-center justify-between gap-4 border-b border-[var(--border)] px-5 py-3">
        <div className="flex min-w-0 items-center gap-3">
          <button
            aria-label="Return to directory"
            className="inline-flex size-8 shrink-0 items-center justify-center rounded-lg border border-[var(--border)] text-[var(--muted)] transition hover:bg-[var(--subtle)] hover:text-[var(--text)]"
            onClick={onBack}
            type="button"
          >
            <ArrowLeft aria-hidden="true" className="size-4" />
          </button>
          <div className="min-w-0">
            <p className="truncate text-sm font-medium text-[var(--text)]" title={filePath}>
              {filePath}
            </p>
            <p className="mt-0.5 text-xs text-[var(--muted)]">{formatFileSize(size)}</p>
          </div>
        </div>
      </header>

      {isPending && <LoadingState message="Loading file..." />}
      {isError && (
        <ErrorState error={error} fallback="The repository file could not be loaded." />
      )}
      {!isPending && !isError && (
        <pre tabIndex={0} role="region" aria-label="File content" className="max-h-[38rem] overflow-auto bg-[var(--inset)] p-5 text-sm leading-6 text-[var(--text)]">
          <code>{children}</code>
        </pre>
      )}
    </div>
  )
}
