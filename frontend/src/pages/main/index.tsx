import { useState } from 'react'
import type { SubmitEvent } from 'react'
import { Link } from 'react-router'
import { useBoardStore, useBoards } from '../../entities/board'
import { useCardStore } from '../../entities/card'
import { useColumnStore } from '../../entities/column'
import { ApiError, formatRequestError } from '../../shared/lib/api'
import { Alert, Button, Input } from '../../shared/ui'

export function MainPage() {
  const { boards, isLoading } = useBoards()
  const [title, setTitle] = useState('')
  const [error, setError] = useState('')
  const [isSubmitting, setIsSubmitting] = useState(false)

  const submit = async (event: SubmitEvent<HTMLFormElement>) => {
    event.preventDefault()
    if (!title.trim()) {
      return
    }

    setError('')
    setIsSubmitting(true)
    try {
      await useBoardStore.getState().addBoard(title.trim())
      setTitle('')
    } catch (cause) {
      setError(cause instanceof ApiError ? formatRequestError(cause) : 'Не удалось создать доску')
    } finally {
      setIsSubmitting(false)
    }
  }

  const remove = async (boardId: number) => {
    try {
      await useBoardStore.getState().removeBoard(boardId)
      useColumnStore.getState().clearBoard(boardId)
      useCardStore.getState().clearBoard(boardId)
    } catch {
      setError('Не удалось удалить доску')
    }
  }

  return (
    <div className="flex flex-col gap-6">
      <div>
        <h1 className="text-2xl font-semibold text-slate-900">Мои доски</h1>
        <p className="mt-1 text-slate-600">Создайте доску и добавьте в неё колонки.</p>
      </div>

      <form onSubmit={submit} className="flex flex-col gap-3 rounded-lg border border-slate-200 bg-white p-5 sm:flex-row sm:items-end">
        <div className="flex-1">
          <Input name="title" label="Название доски" value={title} onChange={(_, value) => setTitle(value)} placeholder="Например, Работа" />
        </div>
        <Button type="submit" isLoading={isSubmitting}>Создать доску</Button>
      </form>

      <Alert message={error} />

      {isLoading ? (
        <p className="text-slate-500">Загрузка…</p>
      ) : boards.length === 0 ? (
        <div className="rounded-lg border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
          Доски пока не созданы
        </div>
      ) : (
        <ul className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
          {boards.map((board) => (
            <li key={board.board_id} className="flex items-center justify-between gap-3 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
              <Link to={`/boards/${board.board_id}`} className="font-medium text-indigo-600 hover:underline">
                {board.title}
              </Link>
              <Button variant="secondary" onClick={() => void remove(board.board_id)}>Удалить</Button>
            </li>
          ))}
        </ul>
      )}
    </div>
  )
}
