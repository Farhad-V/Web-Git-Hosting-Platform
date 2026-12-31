import { useState } from 'react'
import { useQuery, useQueryClient } from '@tanstack/react-query'
import { FileCode2, GitBranch, PanelLeft, RefreshCw } from 'lucide-react'
import {
  getRepositoryBlob,
  getRepositoryBranches,
  getRepositoryCommit,
  getRepositoryCommits,
  getRepositoryTree,
} from '../../services/repository-browser-service'
import type { Repository } from '../../types/repository'
import { repositoryQueryKeys } from './repository-query-keys'
import { RepositoryFileSidebar } from './RepositoryFileSidebar'
import { PdfViewer } from './PdfViewer'
import { CommitDetails, RecentCommits } from './RepositoryCommitViews'
import { FileViewer, RepositoryPath, TreeViewer } from './RepositoryContentViews'
import { ErrorState, LoadingState } from './RepositoryBrowserFeedback'

interface RepositoryBrowserProps {
  initialBranch?: string
  repository: Repository
}

export function RepositoryBrowser({
  repository,
  initialBranch = '',
}: RepositoryBrowserProps) {
  const queryClient = useQueryClient()

  const [branch, setBranch] = useState(initialBranch)
  const [currentPath, setCurrentPath] = useState('')
  const [selectedFile, setSelectedFile] = useState<string | null>(null)
  const [selectedCommit, setSelectedCommit] = useState<string | null>(null)
  const [sidebarOpen, setSidebarOpen] = useState(true)
  const [expandedPaths, setExpandedPaths] = useState<Set<string>>(new Set())

  const branchesQuery = useQuery({
    queryKey: repositoryQueryKeys.branches(repository.id),
    queryFn: () => getRepositoryBranches(repository.id),
    retry: false,
  })

  const isEmpty =
    branchesQuery.isSuccess &&
    branchesQuery.data.data.length === 0 &&
    branchesQuery.data.default_branch === null

  const selectedBranch =
    branch !== '' ? branch : (branchesQuery.data?.default_branch ?? '')

  const treeQuery = useQuery({
    queryKey: repositoryQueryKeys.tree(repository.id, selectedBranch, currentPath),
    queryFn: () =>
      getRepositoryTree(repository.id, {
        branch: selectedBranch,
        path: currentPath,
      }),
    enabled: selectedBranch !== '' && selectedFile === null,
    retry: false,
  })

  const commitsQuery = useQuery({
    queryKey: repositoryQueryKeys.commits(repository.id, selectedBranch, 10),
    queryFn: () =>
      getRepositoryCommits(repository.id, {
        branch: selectedBranch,
        limit: 10,
      }),
    enabled: selectedBranch !== '',
    retry: false,
  })

  const commitQuery = useQuery({
    queryKey: repositoryQueryKeys.commit(repository.id, selectedCommit ?? ''),
    queryFn: () => getRepositoryCommit(repository.id, selectedCommit ?? ''),
    enabled: selectedCommit !== null,
    retry: false,
  })

  const isPdf = selectedFile?.toLowerCase().endsWith('.pdf') ?? false

  const blobQuery = useQuery({
    queryKey: repositoryQueryKeys.blob(
      repository.id,
      selectedBranch,
      selectedFile ?? '',
    ),
    queryFn: () =>
      getRepositoryBlob(repository.id, {
        branch: selectedBranch,
        path: selectedFile ?? '',
      }),
    enabled: selectedBranch !== '' && selectedFile !== null && !isPdf,
    retry: false,
  })

  const pathSegments = currentPath === '' ? [] : currentPath.split('/')

  // Expand the selected path and its ancestors so the sidebar stays in sync.
  function revealPath(path: string): void {
    setExpandedPaths((previous) => {
      const next = new Set(previous)
      const parts = path.split('/')
      for (let i = 1; i <= parts.length; i++) {
        next.add(parts.slice(0, i).join('/'))
      }
      return next
    })
  }

  function toggleDirectory(path: string): void {
    setExpandedPaths((previous) => {
      const next = new Set(previous)
      if (next.has(path)) next.delete(path)
      else next.add(path)
      return next
    })
  }

  function handleBranchChange(nextBranch: string): void {
    setBranch(nextBranch)
    setExpandedPaths(new Set())
    setCurrentPath('')
    setSelectedFile(null)
    setSelectedCommit(null)
  }

  function openDirectory(path: string): void {
    revealPath(path)
    setCurrentPath(path)
    setSelectedFile(null)
  }

  function openFile(path: string): void {
    const parent = path.includes('/') ? path.slice(0, path.lastIndexOf('/')) : ''
    setCurrentPath(parent)
    revealPath(parent)
    setSelectedFile(path)
  }

  function returnToDirectory(): void {
    setSelectedFile(null)
  }

  function openCommit(commit: string): void {
    setSelectedCommit(commit)
  }

  function returnToCommits(): void {
    setSelectedCommit(null)
  }

  function openBreadcrumb(index: number): void {
    openDirectory(pathSegments.slice(0, index + 1).join('/'))
  }

  function refreshBrowser(): void {
    void queryClient.invalidateQueries({
      queryKey: repositoryQueryKeys.browser(repository.id),
    })
  }

  if (branchesQuery.isPending) {
    return (
      <section className="rounded-xl border border-[var(--border)] glass-panel">
        <LoadingState message="Loading repository state..." />
      </section>
    )
  }

  if (branchesQuery.isError) {
    return (
      <section className="rounded-xl border border-[var(--border)] glass-panel">
        <ErrorState
          error={branchesQuery.error}
          fallback="The repository browser could not be initialized."
        />
      </section>
    )
  }

  if (isEmpty) {
    return <EmptyRepository />
  }

  if (selectedBranch === '') {
    return (
      <section className="rounded-xl border border-[var(--border)] glass-panel">
        <LoadingState message="Resolving default branch..." />
      </section>
    )
  }

  return (
    <section className="overflow-hidden rounded-xl border border-[var(--border)] glass-panel">
      <BrowserHeader onRefresh={refreshBrowser} />

      <div className="flex items-center gap-3 border-b border-[var(--border)] px-4 py-2">
        <button
          type="button"
          aria-expanded={sidebarOpen}
          aria-controls="repository-file-sidebar"
          className="inline-flex items-center gap-2 rounded-md px-2 py-1.5 text-sm font-medium text-[var(--muted)] hover:bg-[var(--subtle)] focus-visible:outline-2 focus-visible:outline-[var(--accent)]"
          onClick={() => setSidebarOpen((open) => !open)}
        >
          <PanelLeft aria-hidden="true" className="size-4" />
          {sidebarOpen ? 'Hide files' : 'Show files'}
        </button>
        <span className="truncate text-xs text-[var(--muted)]" title={selectedBranch}>
          {selectedBranch}
        </span>
      </div>

      <div className={sidebarOpen ? 'grid lg:grid-cols-[16rem_minmax(0,1fr)]' : 'grid min-w-0'}>
        {sidebarOpen && (
          <RepositoryFileSidebar
            repositoryId={repository.id}
            branch={selectedBranch}
            branches={branchesQuery.data.data}
            selectedFile={selectedFile}
            currentPath={currentPath}
            expandedPaths={expandedPaths}
            onToggleDirectory={toggleDirectory}
            onOpenFile={openFile}
            onOpenDirectory={openDirectory}
            onBranchChange={handleBranchChange}
          />
        )}

        <div className={selectedFile === null ? 'grid min-w-0 xl:grid-cols-[minmax(0,1fr)_16rem]' : 'grid min-w-0'}>
          <div className="min-w-0 border-b border-[var(--border)] lg:border-b-0 lg:border-r">
            <RepositoryPath
              segments={pathSegments}
              onOpenDirectory={openDirectory}
              onOpenBreadcrumb={openBreadcrumb}
            />

            {selectedFile !== null ? (
              isPdf ? (
                <PdfViewer
                  key={`${repository.id}:${selectedBranch}:${selectedFile}`}
                  repositoryId={repository.id}
                  branch={selectedBranch}
                  path={selectedFile}
                  onBack={returnToDirectory}
                />
              ) : (
                <FileViewer
                  error={blobQuery.error}
                  filePath={selectedFile}
                  isError={blobQuery.isError}
                  isPending={blobQuery.isPending}
                  onBack={returnToDirectory}
                  size={blobQuery.data?.data.size ?? null}
                >
                  {blobQuery.data?.data.content ?? ''}
                </FileViewer>
              )
            ) : (
              <TreeViewer
                error={treeQuery.error}
                isError={treeQuery.isError}
                isPending={treeQuery.isPending}
                onOpenDirectory={openDirectory}
                onOpenFile={openFile}
                tree={treeQuery.data?.data ?? []}
              />
            )}
          </div>

          <aside>
            {selectedCommit === null ? (
              <RecentCommits
                commits={commitsQuery.data?.data ?? []}
                error={commitsQuery.error}
                isError={commitsQuery.isError}
                isPending={commitsQuery.isPending}
                onOpenCommit={openCommit}
              />
            ) : (
              <CommitDetails
                commit={commitQuery.data?.commit ?? null}
                error={commitQuery.error}
                isError={commitQuery.isError}
                isPending={commitQuery.isPending}
                onBack={returnToCommits}
              />
            )}
          </aside>
        </div>
      </div>
    </section>
  )
}

function BrowserHeader({ onRefresh }: { onRefresh: () => void }) {
  return (
    <header className="flex flex-col gap-4 border-b border-[var(--border)] px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
      <div className="flex items-center gap-3">
        <span className="grid size-9 place-items-center rounded-lg bg-blue-500/10 text-[var(--accent)]">
          <FileCode2 aria-hidden="true" className="size-4" />
        </span>
        <div>
          <h2 className="font-semibold text-[var(--text)]">Repository browser</h2>
          <p className="mt-0.5 text-sm text-[var(--muted)]">
            Browse Git-native branches, files, and recent commits.
          </p>
        </div>
      </div>
      <button
        aria-label="Refresh repository browser"
        className="inline-flex size-9 items-center justify-center rounded-lg border border-[var(--border)] text-[var(--muted)] transition hover:bg-[var(--subtle)] hover:text-[var(--text)]"
        onClick={onRefresh}
        type="button"
      >
        <RefreshCw aria-hidden="true" className="size-4" />
      </button>
    </header>
  )
}

function EmptyRepository() {
  return (
    <section className="rounded-xl border border-[var(--border)] glass-panel p-6">
      <div className="flex items-start gap-4">
        <span className="grid size-11 shrink-0 place-items-center rounded-lg bg-blue-500/10 text-[var(--accent)]">
          <GitBranch aria-hidden="true" className="size-5" />
        </span>
        <div>
          <h2 className="font-semibold text-[var(--text)]">Empty repository</h2>
          <p className="mt-2 max-w-2xl text-sm leading-6 text-[var(--muted)]">
            This repository does not contain a committed branch yet.
            Push the first branch through Git Smart HTTP and the
            repository browser will use the Git-native default branch.
          </p>
        </div>
      </div>
    </section>
  )
}
