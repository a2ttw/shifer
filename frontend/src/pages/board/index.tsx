import { useState } from 'react'
import type { DragEvent, SubmitEvent } from 'react'
import { Link, useParams } from 'react-router'
import { useBoards } from '../../entities/board'
import { useCardStore, useCards } from '../../entities/card'
import { useColumnStore, useColumns } from '../../entities/column'
import { ApiError, formatRequestError } from '../../shared/lib/api'
import { Alert, Button, Input } from '../../shared/ui'

const colors = [
  { value: '', label: 'Без цвета' },
  { value: 'fef08a', label: 'Жёлтый' },
  { value: 'fbcfe8', label: 'Розовый' },
  { value: 'bae6fd', label: 'Голубой' },
  { value: 'bbf7d0', label: 'Зелёный' },
]

export function BoardPage() {
  const { boardId: param } = useParams()
  const boardId = Number(param)

  const { boards } = useBoards()
  const { columns, isLoading } = useColumns(boardId)
  const { cards } = useCards(boardId)

  const [columnTitle, setColumnTitle] = useState('')
  const [columnColor, setColumnColor] = useState('')
  const [cardTitles, setCardTitles] = useState<Record<number, string>>({})
  const [error, setError] = useState('')

  const showError = (cause: unknown, fallback: string) => {
    setError(cause instanceof ApiError ? formatRequestError(cause) : fallback)
  }

  if (!Number.isInteger(boardId)) {
    return <p className="text-slate-500">Доска не найдена. <Link to="/" className="text-indigo-600">На главную</Link></p>
  }

  const board = boards.find((item) => item.board_id === boardId)

  const addColumn = async (event: SubmitEvent<HTMLFormElement>) => {
    event.preventDefault()
    if (!columnTitle.trim()) {
      return
    }

    setError('')
    try {
      await useColumnStore.getState().addColumn(boardId, columnTitle.trim(), columnColor || null)
      setColumnTitle('')
      setColumnColor('')
    } catch (cause) {
      showError(cause, 'Не удалось создать колонку')
    }
  }

  const addCard = async (event: SubmitEvent<HTMLFormElement>, columnId: number) => {
    event.preventDefault()
    const title = cardTitles[columnId] ?? ''
    if (!title.trim()) {
      return
    }

    setError('')
    try {
      await useCardStore.getState().addCard(boardId, columnId, title.trim())
      setCardTitles((previous) => ({ ...previous, [columnId]: '' }))
    } catch (cause) {
      showError(cause, 'Не удалось создать карточку')
    }
  }

  const changeColumn = async (columnId: number, direction: 'left' | 'right') => {
    try {
      await useColumnStore.getState().move(boardId, columnId, direction)
    } catch (cause) {
      showError(cause, 'Не удалось переместить колонку')
    }
  }

  const dropCard = async (event: DragEvent<HTMLElement>, columnId: number) => {
    event.preventDefault()
    const cardId = Number(event.dataTransfer.getData('text/plain'))
    if (!Number.isInteger(cardId)) {
      return
    }

    const count = cards.filter((card) => card.column_id === columnId).length
    try {
      await useCardStore.getState().move(boardId, cardId, columnId, count)
    } catch {
      setError('Не удалось переместить карточку')
    }
  }

  return (
    <div className="flex flex-col gap-6">
      <div className="flex items-center justify-between gap-4">
        <div>
          <Link to="/" className="text-sm text-indigo-600 hover:underline">← Все доски</Link>
          <h1 className="mt-1 text-2xl font-semibold text-slate-900">{board?.title ?? `Доска №${boardId}`}</h1>
        </div>
      </div>

      <Alert message={error} />

      <form onSubmit={addColumn} className="flex flex-col gap-3 rounded-lg border border-slate-200 bg-white p-5 sm:flex-row sm:items-end">
        <div className="flex-1">
          <Input name="columnTitle" label="Новая колонка" value={columnTitle} onChange={(_, value) => setColumnTitle(value)} placeholder="Например, В работе" />
        </div>
        <label className="flex flex-col gap-1 text-sm font-medium text-slate-700">
          Цвет
          <select
            value={columnColor}
            onChange={(event) => setColumnColor(event.target.value)}
            className="rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm outline-none"
          >
            {colors.map((color) => (
              <option key={color.value} value={color.value}>{color.label}</option>
            ))}
          </select>
        </label>
        <Button type="submit">Добавить колонку</Button>
      </form>

      {isLoading ? (
        <p className="text-slate-500">Загрузка…</p>
      ) : (
        <div className="grid items-start gap-4 md:grid-cols-2 lg:grid-cols-3">
          {columns.map((column) => {
            const columnCards = cards
              .filter((card) => card.column_id === column.column_id)
              .sort((a, b) => a.sort_index - b.sort_index)

            return (
              <section
                key={column.column_id}
                onDragOver={(event) => event.preventDefault()}
                onDrop={(event) => void dropCard(event, column.column_id)}
                className="flex min-h-48 flex-col gap-3 rounded-lg border border-slate-200 bg-white p-4"
                style={column.color ? { backgroundColor: `#${column.color}` } : undefined}
              >
                <header className="flex items-center justify-between gap-2">
                  <h2 className="font-semibold text-slate-900">{column.title}</h2>
                  <div className="flex gap-1">
                    <Button variant="secondary" onClick={() => void changeColumn(column.column_id, 'left')}>←</Button>
                    <Button variant="secondary" onClick={() => void changeColumn(column.column_id, 'right')}>→</Button>
                    <Button variant="secondary" onClick={() => void useColumnStore.getState().removeColumn(boardId, column.column_id).catch((cause: unknown) => showError(cause, 'Не удалось удалить колонку'))}>×</Button>
                  </div>
                </header>

                <ul className="flex flex-col gap-2">
                  {columnCards.map((card) => (
                    <li
                      key={card.card_id}
                      draggable
                      onDragStart={(event) => event.dataTransfer.setData('text/plain', String(card.card_id))}
                      className="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm"
                    >
                      <span>{card.title}</span>
                      <button
                        type="button"
                        onClick={() => void useCardStore.getState().removeCard(boardId, card.card_id).catch((cause: unknown) => showError(cause, 'Не удалось удалить карточку'))}
                        className="text-slate-400 hover:text-red-600"
                        aria-label="Удалить карточку"
                      >
                        ×
                      </button>
                    </li>
                  ))}
                </ul>

                <form onSubmit={(event) => void addCard(event, column.column_id)} className="mt-auto flex gap-2">
                  <input
                    value={cardTitles[column.column_id] ?? ''}
                    onChange={(event) => setCardTitles((previous) => ({ ...previous, [column.column_id]: event.target.value }))}
                    placeholder="Новая карточка"
                    className="min-w-0 flex-1 rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-indigo-200"
                  />
                  <Button type="submit">+</Button>
                </form>
              </section>
            )
          })}
        </div>
      )}
    </div>
  )
}
