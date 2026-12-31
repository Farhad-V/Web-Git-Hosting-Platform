import { ArrowLeft, GitCommitHorizontal, History } from 'lucide-react'
import type { RepositoryCommit, RepositoryCommitDetails } from '../../types/repository-browser'
import { EmptyState, ErrorState, LoadingState } from './RepositoryBrowserFeedback'

function formatDate(value: string | null): string {
  if (value === null) return 'Unknown'

  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return 'Unknown'

  return new Intl.DateTimeFormat('en', {
    dateStyle: 'medium',
    timeStyle: 'short',
  }).format(date)
}

function shortHash(value: string): string {
  return value.slice(0, 7)
}

interface RecentCommitsProps {
  commits: RepositoryCommit[]
  isPending: boolean
  isError: boolean
  error: unknown
  onOpenCommit: (commit: string) => void
}

export function RecentCommits({
  commits,
  isPending,
  isError,
  error,
  onOpenCommit,
}: RecentCommitsProps) {
  const hasLoaded = !isPending && !isError

  return (
    <>
      <header className="flex items-center gap-2 border-b border-[var(--border)] px-5 py-4">
        <History aria-hidden="true" className="size-4 text-[var(--accent)]" />
        <h3 className="font-semibold text-[var(--text)]">Recent commits</h3>
      </header>

      <div className="max-h-[32rem] overflow-y-auto">
        {isPending && <LoadingState message="Loading commits..." />}
        {isError && (
          <ErrorState error={error} fallback="Recent commits could not be loaded." />
        )}
        {hasLoaded && commits.length === 0 && (
          <EmptyState message="No commits found on this branch." />
        )}
        {hasLoaded &&
          commits.map((commit) => (
            <button
              aria-label={`View commit ${shortHash(commit.hash)}`}
              className="block w-full border-b border-[var(--border)] px-5 py-4 text-left transition last:border-b-0 hover:bg-[var(--subtle)]"
              key={commit.hash}
              onClick={() => onOpenCommit(commit.hash)}
              type="button"
            >
              <div className="flex items-start gap-3">
                <span className="mt-0.5 grid size-8 shrink-0 place-items-center rounded-lg bg-[var(--subtle)] text-[var(--muted)]">
                  <GitCommitHorizontal aria-hidden="true" className="size-4" />
                </span>
                <div className="min-w-0">
                  <h4
                    className="line-clamp-2 text-sm font-medium leading-5 text-[var(--text)]"
                    title={commit.subject}
                  >
                    {commit.subject}
                  </h4>
                  <p className="mt-1 truncate text-xs text-[var(--muted)]">
                    {commit.author.name}
                  </p>
                  <div className="mt-2 flex flex-wrap items-center gap-2 text-xs text-[var(--muted)]">
                    <code className="rounded bg-black/20 px-1.5 py-0.5 font-mono text-[var(--accent)]">
                      {shortHash(commit.hash)}
                    </code>
                    <span>{formatDate(commit.authored_at)}</span>
                  </div>
                </div>
              </div>
            </button>
          ))}
      </div>
    </>
  )
}

interface CommitDetailsProps {
  commit: RepositoryCommitDetails | null
  isPending: boolean
  isError: boolean
  error: unknown
  onBack: () => void
}

export function CommitDetails({
  commit,
  isPending,
  isError,
  error,
  onBack,
}: CommitDetailsProps) {
  return (
    <>
      <header className="flex items-center gap-3 border-b border-[var(--border)] px-5 py-4">
        <button
          aria-label="Back to recent commits"
          className="inline-flex size-8 shrink-0 items-center justify-center rounded-lg border border-[var(--border)] text-[var(--muted)] transition hover:bg-[var(--subtle)] hover:text-[var(--text)]"
          onClick={onBack}
          type="button"
        >
          <ArrowLeft aria-hidden="true" className="size-4" />
        </button>
        <div className="flex min-w-0 items-center gap-2">
          <GitCommitHorizontal aria-hidden="true" className="size-4 shrink-0 text-[var(--accent)]" />
          <h3 className="font-semibold text-[var(--text)]">Commit details</h3>
        </div>
      </header>

      {isPending && <LoadingState message="Loading commit details..." />}
      {isError && (
        <ErrorState error={error} fallback="The commit details could not be loaded." />
      )}
      {!isPending && !isError && commit !== null && (
        <div className="max-h-[32rem] space-y-5 overflow-y-auto p-5">
          <div>
            <p className="text-xs font-medium uppercase tracking-wide text-[var(--muted)]">Message</p>
            <p className="mt-2 whitespace-pre-wrap break-words text-sm leading-6 text-[var(--text)]">
              {commit.message}
            </p>
          </div>
          <CommitIdentity
            email={commit.author_email}
            label="Author"
            name={commit.author_name}
            timestamp={commit.authored_at}
          />
          <CommitIdentity
            email={commit.committer_email}
            label="Committer"
            name={commit.committer_name}
            timestamp={commit.committed_at}
          />
          <CommitReference label="Commit" value={commit.id} />
          <CommitReference label="Tree" value={commit.tree} />
          <div>
            <p className="text-xs font-medium uppercase tracking-wide text-[var(--muted)]">Parents</p>
            {commit.parents.length === 0 ? (
              <p className="mt-2 text-sm text-[var(--muted)]">Root commit</p>
            ) : (
              <div className="mt-2 space-y-2">
                {commit.parents.map((parent) => (
                  <code
                    className="block break-all rounded-lg bg-black/20 px-3 py-2 font-mono text-xs text-[var(--muted)]"
                    key={parent}
                  >
                    {parent}
                  </code>
                ))}
              </div>
            )}
          </div>
        </div>
      )}
    </>
  )
}

interface CommitIdentityProps {
  label: string
  name: string
  email: string
  timestamp: string
}

function CommitIdentity({ label, name, email, timestamp }: CommitIdentityProps) {
  return (
    <div>
      <p className="text-xs font-medium uppercase tracking-wide text-[var(--muted)]">{label}</p>
      <p className="mt-2 text-sm font-medium text-[var(--text)]">{name}</p>
      <p className="mt-1 break-all text-xs text-[var(--muted)]">{email}</p>
      <p className="mt-1 text-xs text-[var(--muted)]">{formatDate(timestamp)}</p>
    </div>
  )
}

function CommitReference({ label, value }: { label: string; value: string }) {
  return (
    <div>
      <p className="text-xs font-medium uppercase tracking-wide text-[var(--muted)]">{label}</p>
      <code className="mt-2 block break-all rounded-lg bg-black/20 px-3 py-2 font-mono text-xs text-[var(--accent)]">
        {value}
      </code>
    </div>
  )
}
