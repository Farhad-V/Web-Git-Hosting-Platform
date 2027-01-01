import {
  QueryClient,
  QueryClientProvider,
} from '@tanstack/react-query'
import {
  fireEvent,
  render,
  screen,
  waitFor,
} from '@testing-library/react'
import {
  beforeEach,
  describe,
  expect,
  it,
  vi,
} from 'vitest'
import {
  getRepositoryBlob,
  getRepositoryBranches,
  getRepositoryCommit,
  getRepositoryCommits,
  getRepositoryTree,
} from '../../services/repository-browser-service'
import type { Repository } from '../../types/repository'
import { RepositoryBrowser } from './RepositoryBrowser'

vi.mock(
  '../../services/repository-browser-service',
  () => ({
    getRepositoryBlob:
      vi.fn(),

    getRepositoryBranches:
      vi.fn(),

    getRepositoryCommit:
      vi.fn(),

    getRepositoryCommits:
      vi.fn(),

    getRepositoryTree:
      vi.fn(),
  }),
)

const repository: Repository = {
  id: 36,
  name:
    'test-project',
  full_name:
    'farhad-dev/test-project',
  visibility:
    'public',
  owner: {
    id: 1,
    name:
      'Farhad Valizadegan',
    username:
      'farhad-dev',
  },
  created_at:
    '2026-08-20T10:00:00.000Z',
  updated_at:
    '2026-08-20T10:00:00.000Z',
}

const commitHash =
  '0123456789abcdef0123456789abcdef01234567'

function renderBrowser() {
  const queryClient =
    new QueryClient({
      defaultOptions: {
        queries: {
          retry: false,
        },
        mutations: {
          retry: false,
        },
      },
    })

  return render(
    <QueryClientProvider
      client={
        queryClient
      }
    >
      <RepositoryBrowser
        repository={
          repository
        }
      />
    </QueryClientProvider>,
  )
}

function mockBrowsableRepository(): void {
  vi.mocked(
    getRepositoryBranches,
  ).mockResolvedValue({
    data: [
      {
        name: 'main',
        commit:
          commitHash,
        committed_at:
          '2026-08-20T10:00:00+00:00',
        subject:
          'Initial repository content',
      },
    ],
    default_branch:
      'main',
  })

  vi.mocked(
    getRepositoryTree,
  ).mockResolvedValue({
    data: [
      {
        name:
          'README.md',
        path:
          'README.md',
        type:
          'file',
        mode:
          '100644',
        object_id:
          'abcdef0123456789abcdef0123456789abcdef01',
        size: 42,
      },
    ],
    branch:
      'main',
    path: '',
  })

  vi.mocked(
    getRepositoryCommits,
  ).mockResolvedValue({
    data: [
      {
        hash:
          commitHash,
        parents: [],
        author: {
          name:
            'Repository Browser Test',
          email:
            'browser@example.test',
        },
        authored_at:
          '2026-08-20T10:00:00+00:00',
        subject:
          'Initial repository content',
      },
    ],
    branch:
      'main',
  })
}

describe(
  'RepositoryBrowser',
  () => {
    beforeEach(() => {
      vi.clearAllMocks()

      vi.mocked(
        getRepositoryBlob,
      ).mockReset()

      vi.mocked(
        getRepositoryTree,
      ).mockReset()

      vi.mocked(
        getRepositoryCommit,
      ).mockReset()

      vi.mocked(
        getRepositoryCommits,
      ).mockReset()

      vi.mocked(
        getRepositoryBranches,
      ).mockReset()
    })

    it('renders the controlled empty repository state without requesting tree or commits', async () => {
      vi.mocked(
        getRepositoryBranches,
      ).mockResolvedValue({
        data: [],
        default_branch:
          null,
      })

      renderBrowser()

      expect(
        await screen.findByRole(
          'heading',
          {
            name:
              /empty repository/i,
          },
        ),
      ).toBeInTheDocument()

      expect(
        screen.getByText(
          /does not contain a committed branch yet/i,
        ),
      ).toBeInTheDocument()

      expect(
        getRepositoryTree,
      ).not.toHaveBeenCalled()

      expect(
        getRepositoryCommits,
      ).not.toHaveBeenCalled()
    })

    it('uses the Git-native default branch returned by the branches endpoint', async () => {
      mockBrowsableRepository()

      renderBrowser()

      await waitFor(() => {
        expect(
          getRepositoryTree,
        ).toHaveBeenCalledWith(
          36,
          {
            branch:
              'main',
            path: '',
          },
        )
      })

      await waitFor(() => {
        expect(
          getRepositoryCommits,
        ).toHaveBeenCalledWith(
          36,
          {
            branch:
              'main',
            limit: 10,
          },
        )
      })

      expect(
        screen.getByLabelText(
          /repository branch/i,
        ),
      ).toHaveValue(
        'main',
      )

      expect(
        (await screen.findAllByText('README.md'))[0],
      ).toBeInTheDocument()

      expect(
        screen.getByText(
          'Initial repository content',
        ),
      ).toBeInTheDocument()
    })

    it('loads and displays commit details when a recent commit is selected', async () => {
      mockBrowsableRepository()

      vi.mocked(
        getRepositoryCommit,
      ).mockResolvedValue({
        commit: {
          id:
            commitHash,
          tree:
            'abcdef0123456789abcdef0123456789abcdef01',
          parents: [],
          author_name:
            'Repository Browser Test',
          author_email:
            'browser@example.test',
          authored_at:
            '2026-08-20T10:00:00+00:00',
          committer_name:
            'Repository Committer',
          committer_email:
            'committer@example.test',
          committed_at:
            '2026-08-20T10:05:00+00:00',
          message:
            'Initial repository content',
        },
      })

      renderBrowser()

      const commitButton =
        await screen.findByRole(
          'button',
          {
            name:
              /initial repository content.*0123456/i,
          },
        )

      fireEvent.click(
        commitButton,
      )

      await waitFor(() => {
        expect(
          getRepositoryCommit,
        ).toHaveBeenCalledWith(
          36,
          commitHash,
        )
      })

      expect(
        await screen.findByRole(
          'heading',
          {
            name:
              /commit details/i,
          },
        ),
      ).toBeInTheDocument()

      expect(
        screen.getByText(
          'Repository Committer',
        ),
      ).toBeInTheDocument()

      expect(
        screen.getByText(
          'committer@example.test',
        ),
      ).toBeInTheDocument()

      expect(
        screen.getByText(
          'browser@example.test',
        ),
      ).toBeInTheDocument()

      expect(
        screen.getByText(
          commitHash,
        ),
      ).toBeInTheDocument()

      expect(
        screen.getByText(
          'abcdef0123456789abcdef0123456789abcdef01',
        ),
      ).toBeInTheDocument()

      expect(
        screen.getByRole(
          'button',
          {
            name:
              /back to recent commits/i,
          },
        ),
      ).toBeInTheDocument()
    })

    it('keeps file navigation, disabled submodules and branch resets consistent', async () => {
      mockBrowsableRepository()

      vi.mocked(getRepositoryBranches).mockResolvedValue({
        data: [
          {
            name: 'main',
            commit: commitHash,
            committed_at: null,
            subject: 'Initial repository content',
          },
          {
            name: 'feature',
            commit: commitHash,
            committed_at: null,
            subject: 'Feature branch',
          },
        ],
        default_branch: 'main',
      })
      const objectId = 'abcdef0123456789abcdef0123456789abcdef01'
      vi.mocked(getRepositoryTree).mockImplementation(async (_id, params) => {
        const branch = params?.branch ?? 'main'
        const path = params?.path ?? ''

        if (branch === 'feature') {
          return {
            branch,
            path,
            data: [{
              name: 'feature-only.txt',
              path: 'feature-only.txt',
              type: 'file',
              mode: '100644',
              object_id: objectId,
              size: 12,
            }],
          }
        }
        if (path === 'docs') {
          return {
            branch,
            path,
            data: [{
              name: 'notes.txt',
              path: 'docs/notes.txt',
              type: 'file',
              mode: '100644',
              object_id: objectId,
              size: 1536,
            }],
          }
        }
        return {
          branch,
          path,
          data: [
            {
              name: 'docs',
              path: 'docs',
              type: 'directory',
              mode: '040000',
              object_id: objectId,
              size: null,
            },
            {
              name: 'third-party',
              path: 'third-party',
              type: 'submodule',
              mode: '160000',
              object_id: objectId,
              size: null,
            },
          ],
        }
      })
      vi.mocked(getRepositoryBlob).mockResolvedValue({
        branch: 'main',
        data: {
          path: 'docs/notes.txt',
          size: 1536,
          content: 'Synthetic documentation text',
          encoding: 'utf-8',
        },
      })

      renderBrowser()

      expect(await screen.findByRole('button', { name: 'Submodule third-party' })).toBeDisabled()
      expect(getRepositoryBlob).not.toHaveBeenCalled()

      fireEvent.click(await screen.findByRole('button', { name: 'Open folder docs' }))
      fireEvent.click(await screen.findByRole('button', { name: 'Open file docs/notes.txt' }))

      expect(await screen.findByText('Synthetic documentation text', { exact: true })).toBeInTheDocument()
      expect(screen.getByText('1.5 KB', { exact: true })).toBeInTheDocument()
      expect(getRepositoryBlob).toHaveBeenCalledWith(36, { branch: 'main', path: 'docs/notes.txt' })

      fireEvent.click(screen.getByRole('button', { name: 'Return to directory' }))
      expect(screen.queryByText('Synthetic documentation text', { exact: true })).not.toBeInTheDocument()
      expect(await screen.findByRole('button', { name: 'Open file docs/notes.txt' })).toBeInTheDocument()
      fireEvent.click(screen.getByRole('button', { name: 'Open file docs/notes.txt' }))
      expect(await screen.findByText('Synthetic documentation text', { exact: true })).toBeInTheDocument()

      fireEvent.change(screen.getByLabelText('Repository branch'), { target: { value: 'feature' } })

      expect(await screen.findByRole('button', { name: 'Open file feature-only.txt' })).toBeInTheDocument()
      expect(screen.queryByText('Synthetic documentation text', { exact: true })).not.toBeInTheDocument()
      expect(screen.queryByRole('button', { name: 'Open file docs/notes.txt' })).not.toBeInTheDocument()
      expect(getRepositoryTree).toHaveBeenCalledWith(36, { branch: 'feature', path: '' })
      expect(getRepositoryCommits).toHaveBeenCalledWith(36, { branch: 'feature', limit: 10 })
    })

    it('renders repository-controlled values as text instead of executable HTML', async () => {
      const maliciousSubject =
        '<img src=x onerror="window.__gitforge_xss = true">'

      const maliciousAuthor =
        '<script>window.__gitforge_xss = true</script>'

      const maliciousFileName =
        '<img src=x onerror="alert(1)">.txt'

      vi.mocked(
        getRepositoryBranches,
      ).mockResolvedValue({
        data: [
          {
            name:
              'main',
            commit:
              commitHash,
            committed_at:
              '2026-08-20T10:00:00+00:00',
            subject:
              maliciousSubject,
          },
        ],
        default_branch:
          'main',
      })

      vi.mocked(
        getRepositoryTree,
      ).mockResolvedValue({
        data: [
          {
            name:
              maliciousFileName,
            path:
              maliciousFileName,
            type:
              'file',
            mode:
              '100644',
            object_id:
              'abcdef0123456789abcdef0123456789abcdef01',
            size: 42,
          },
        ],
        branch:
          'main',
        path: '',
      })

      vi.mocked(
        getRepositoryCommits,
      ).mockResolvedValue({
        data: [
          {
            hash:
              commitHash,
            parents: [],
            author: {
              name:
                maliciousAuthor,
              email:
                'attacker@example.test',
            },
            authored_at:
              '2026-08-20T10:00:00+00:00',
            subject:
              maliciousSubject,
          },
        ],
        branch:
          'main',
      })

      const {
        container,
      } = renderBrowser()

      expect(
        (await screen.findAllByText(maliciousFileName))[0],
      ).toBeInTheDocument()

      expect(
        screen.getAllByText(
          maliciousSubject,
        ).length,
      ).toBeGreaterThan(
        0,
      )

      expect(
        screen.getByText(
          maliciousAuthor,
        ),
      ).toBeInTheDocument()

      expect(
        container.querySelector(
          'script',
        ),
      ).toBeNull()

      expect(
        container.querySelector(
          'img',
        ),
      ).toBeNull()

      expect(
        (
          window as typeof window & {
            __gitforge_xss?: boolean
          }
        ).__gitforge_xss,
      ).toBeUndefined()
    })
  },
)